<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsManagementMode;
use Vented\Enums\DnsProvider;

final readonly class DnsManagementModeOption
{
    /**
     * @param  list<DnsProviderConnectionRef>  $connections
     */
    public function __construct(
        public array $connections,
        public string $description,
        public string $icon,
        public string $label,
        public ?DnsProvider $provider,
        public DnsManagementMode $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            connections: array_map(static fn (mixed $value): DnsProviderConnectionRef => DnsProviderConnectionRef::fromArray(self::objectValue($value)), self::listValue($data['connections'])),
            description: (string) $data['description'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            provider: $data['provider'] === null ? null : DnsProvider::from((string) $data['provider']),
            value: DnsManagementMode::from((string) $data['value']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['connections'] = array_map(static fn (DnsProviderConnectionRef $value) => $value->toArray(), $this->connections);
        $data['description'] = $this->description;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['provider'] = $this->provider === null ? null : $this->provider->value;
        $data['value'] = $this->value->value;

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
