<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AppReadinessStep;
use Vented\Enums\AppReadinessStepState;

final readonly class AppReadinessStepData
{
    public function __construct(
        public ?AppOverviewActionData $action,
        public ?string $hint,
        public AppReadinessStep $key,
        public AppReadinessStepState $state,
        public string $title,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: $data['action'] === null ? null : AppOverviewActionData::fromArray(self::objectValue($data['action'])),
            hint: $data['hint'] === null ? null : (string) $data['hint'],
            key: AppReadinessStep::from((string) $data['key']),
            state: AppReadinessStepState::from((string) $data['state']),
            title: (string) $data['title'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['action'] = $this->action === null ? null : $this->action->toArray();
        $data['hint'] = $this->hint === null ? null : $this->hint;
        $data['key'] = $this->key->value;
        $data['state'] = $this->state->value;
        $data['title'] = $this->title;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function objectValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an object value.');
        }

        /** @var array<string, mixed> $value */
        return $value;
    }
}
