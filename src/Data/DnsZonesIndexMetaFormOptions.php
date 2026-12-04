<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsZonesIndexMetaFormOptions
{
    /**
     * @param  list<FormOption>  $services
     * @param  list<DnsZoneTypeOption>  $types
     */
    public function __construct(
        public array $services,
        public array $types,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            services: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['services'])),
            types: array_map(static fn (mixed $value): DnsZoneTypeOption => DnsZoneTypeOption::fromArray(self::objectValue($value)), self::listValue($data['types'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['services'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->services);
        $data['types'] = array_map(static fn (DnsZoneTypeOption $value) => $value->toArray(), $this->types);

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
