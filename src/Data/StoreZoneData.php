<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DomainType;
use Vented\OptionalValue;

final readonly class StoreZoneData
{
    /**
     * @param  list<string>  $services
     */
    public function __construct(
        public string $domain,
        public array $services,
        public DomainType|OptionalValue $type = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            domain: (string) $data['domain'],
            services: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['services'])),
            type: array_key_exists('type', $data) ? DomainType::from((string) $data['type']) : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['domain'] = $this->domain;
        $data['services'] = $this->services;
        if ($this->type !== OptionalValue::Missing) {
            $data['type'] = $this->type->value;
        }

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
