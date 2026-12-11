<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsZoneTypeOption
{
    /**
     * @param  list<string>  $parents
     */
    public function __construct(
        public bool $can_manage_dns,
        public string $description,
        public string $icon,
        public string $label,
        public array $parents,
        public ?string $unavailable_reason,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_manage_dns: (bool) $data['can_manage_dns'],
            description: (string) $data['description'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            parents: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['parents'])),
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_manage_dns'] = $this->can_manage_dns;
        $data['description'] = $this->description;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['parents'] = $this->parents;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;
        $data['value'] = $this->value;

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
