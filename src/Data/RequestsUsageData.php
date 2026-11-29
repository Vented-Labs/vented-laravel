<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class RequestsUsageData
{
    /**
     * @param  list<int>  $trend
     */
    public function __construct(
        public int $last_hour,
        public array $trend,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            last_hour: (int) $data['last_hour'],
            trend: array_map(static fn (mixed $value): int => (int) $value, self::listValue($data['trend'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['last_hour'] = $this->last_hour;
        $data['trend'] = $this->trend;

        return $data;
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
