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
