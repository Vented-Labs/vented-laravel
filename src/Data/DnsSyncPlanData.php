<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsSyncPlanData
{
    /**
     * @param  array<string, mixed>  $counts
     * @param  list<DnsSyncPlanItemData>  $items
     */
    public function __construct(
        public array $counts,
        public string $fingerprint,
        public bool $has_changes,
        public bool $has_conflicts,
        public array $items,
        public ?string $ssl_mode,
        public ?string $ssl_mode_warning,
        public string $zone_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            counts: self::objectValue($data['counts']),
            fingerprint: (string) $data['fingerprint'],
            has_changes: (bool) $data['has_changes'],
            has_conflicts: (bool) $data['has_conflicts'],
            items: array_map(static fn (mixed $value): DnsSyncPlanItemData => DnsSyncPlanItemData::fromArray(self::objectValue($value)), self::listValue($data['items'])),
            ssl_mode: $data['ssl_mode'] === null ? null : (string) $data['ssl_mode'],
            ssl_mode_warning: $data['ssl_mode_warning'] === null ? null : (string) $data['ssl_mode_warning'],
            zone_id: (string) $data['zone_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['counts'] = $this->counts;
        $data['fingerprint'] = $this->fingerprint;
        $data['has_changes'] = $this->has_changes;
        $data['has_conflicts'] = $this->has_conflicts;
        $data['items'] = array_map(static fn (DnsSyncPlanItemData $value) => $value->toArray(), $this->items);
        $data['ssl_mode'] = $this->ssl_mode === null ? null : $this->ssl_mode;
        $data['ssl_mode_warning'] = $this->ssl_mode_warning === null ? null : $this->ssl_mode_warning;
        $data['zone_id'] = $this->zone_id;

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

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
