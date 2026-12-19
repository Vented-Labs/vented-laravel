<?php

declare(strict_types=1);

namespace Vented;

use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Vented\Data\ActionRunData;
use Vented\Data\StoreActionRunData;

final readonly class ActionBatch
{
    /** @param list<string> $apps */
    public function __construct(
        private Vented $client,
        private string $project,
        private string $environment,
        private array $apps,
        private string $builtin,
    ) {
        $targets = collect($apps);
        if (! $targets->count() || $targets->count() > 10 || $targets->uniqueStrict()->count() !== $targets->count()
            || ! $targets->every(fn ($id): bool => is_string($id) && filled($id))) {
            throw new InvalidArgumentException('Specify one to ten distinct app IDs.');
        }
    }

    public function schedule(Schedule $schedule): CallbackEvent
    {
        $identity = [$this->project, $this->environment, $this->apps, $this->builtin];

        return $schedule->call(fn () => $this->run())
            ->name('vented-actions:'.hash('sha256', json_encode($identity, JSON_THROW_ON_ERROR)))
            ->withoutOverlapping(60);
    }

    /** @return array<string, ActionRunData> */
    public function run(): array
    {
        $results = [];
        foreach ($this->apps as $app) {
            $discovery = $this->execute($app, 'discover', null);
            $actions = $discovery->result['actions'] ?? [];
            $offer = collect(is_array($actions) ? $actions : [])->firstWhere('id', $this->builtin);
            if (($offer['publisher'] ?? null) !== 'vented' || ($offer['revision'] ?? null) !== '1'
                || ($offer['mutating'] ?? null) !== false || isset($offer['software'])) {
                throw new RuntimeException("No eligible diagnostic offered by app {$app}.");
            }
            $results[$app] = $this->execute($app, $this->builtin, $discovery->id);
        }

        return $results;
    }

    private function execute(string $app, string $builtin, ?string $discovery): ActionRunData
    {
        $runs = $this->client->appActionRuns();
        $request = new StoreActionRunData($builtin, $discovery, (string) Str::uuid());
        $run = $runs->create($this->project, $this->environment, $app, $request)->data;
        $deadline = now()->addMinutes(2);
        while ($run->status->transitional && now()->lt($deadline)) {
            sleep(2);
            $run = $runs->find($this->project, $this->environment, $app, $run->id)->data;
        }
        if ($run->status->value !== 'succeeded' || $run->builtin !== $builtin) {
            throw new RuntimeException("Check action run {$run->id} for app {$app} before continuing.");
        }

        return $run;
    }
}
