<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsZoneTypeOption
{
    /**
     * @param  list<string>  $locked_services
     * @param  list<string>  $parents
     * @param  list<string>  $services
     * @param  array<string, mixed>  $unavailable_services
     */
    public function __construct(
        public string $description,
        public string $icon,
        public string $label,
        public array $locked_services,
        public array $parents,
        public array $services,
        public ?string $unavailable_reason,
        public array $unavailable_services,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: (string) $data['description'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            locked_services: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['locked_services'])),
            parents: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['parents'])),
            services: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['services'])),
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
            unavailable_services: self::objectValue($data['unavailable_services']),
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['description'] = $this->description;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['locked_services'] = $this->locked_services;
        $data['parents'] = $this->parents;
        $data['services'] = $this->services;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;
        $data['unavailable_services'] = $this->unavailable_services;
        $data['value'] = $this->value;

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
