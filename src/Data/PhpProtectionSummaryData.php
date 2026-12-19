<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\FirewallMode;

final readonly class PhpProtectionSummaryData
{
    /**
     * @param  list<PhpProtectionCategoryCountData>  $counts_24h
     */
    public function __construct(
        public array $counts_24h,
        public FirewallMode $default_mode,
        public bool $follows_default,
        public bool $has_other_firewall_overrides,
        public FirewallMode $mode,
        public StatusData $status,
        public bool $supported,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            counts_24h: array_map(static fn (mixed $value): PhpProtectionCategoryCountData => PhpProtectionCategoryCountData::fromArray(self::objectValue($value)), self::listValue($data['counts_24h'])),
            default_mode: FirewallMode::from((string) $data['default_mode']),
            follows_default: (bool) $data['follows_default'],
            has_other_firewall_overrides: (bool) $data['has_other_firewall_overrides'],
            mode: FirewallMode::from((string) $data['mode']),
            status: StatusData::fromArray(self::objectValue($data['status'])),
            supported: (bool) $data['supported'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['counts_24h'] = array_map(static fn (PhpProtectionCategoryCountData $value) => $value->toArray(), $this->counts_24h);
        $data['default_mode'] = $this->default_mode->value;
        $data['follows_default'] = $this->follows_default;
        $data['has_other_firewall_overrides'] = $this->has_other_firewall_overrides;
        $data['mode'] = $this->mode->value;
        $data['status'] = $this->status->toArray();
        $data['supported'] = $this->supported;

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
