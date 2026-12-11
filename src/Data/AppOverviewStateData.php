<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AppOverviewState;

final readonly class AppOverviewStateData
{
    public function __construct(
        public ?AppOverviewActionData $action,
        public AppOverviewState $key,
        public string $reason,
        public ?string $reason_template,
        public ?string $since,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: $data['action'] === null ? null : AppOverviewActionData::fromArray(self::objectValue($data['action'])),
            key: AppOverviewState::from((string) $data['key']),
            reason: (string) $data['reason'],
            reason_template: $data['reason_template'] === null ? null : (string) $data['reason_template'],
            since: $data['since'] === null ? null : (string) $data['since'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['action'] = $this->action === null ? null : $this->action->toArray();
        $data['key'] = $this->key->value;
        $data['reason'] = $this->reason;
        $data['reason_template'] = $this->reason_template === null ? null : $this->reason_template;
        $data['since'] = $this->since === null ? null : $this->since;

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
