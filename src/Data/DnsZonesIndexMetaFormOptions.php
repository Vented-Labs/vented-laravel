<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsZonesIndexMetaFormOptions
{
    /**
     * @param  list<DnsManagementModeOption>  $dns_modes
     * @param  list<DnsProviderOption>  $providers
     * @param  list<DnsZoneTypeOption>  $types
     */
    public function __construct(
        public bool $can_manage_org_providers,
        public array $dns_modes,
        public ?string $org_providers_store_url,
        public ?string $org_providers_url,
        public array $providers,
        public array $types,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_manage_org_providers: (bool) $data['can_manage_org_providers'],
            dns_modes: array_map(static fn (mixed $value): DnsManagementModeOption => DnsManagementModeOption::fromArray(self::objectValue($value)), self::listValue($data['dns_modes'])),
            org_providers_store_url: $data['org_providers_store_url'] === null ? null : (string) $data['org_providers_store_url'],
            org_providers_url: $data['org_providers_url'] === null ? null : (string) $data['org_providers_url'],
            providers: array_map(static fn (mixed $value): DnsProviderOption => DnsProviderOption::fromArray(self::objectValue($value)), self::listValue($data['providers'])),
            types: array_map(static fn (mixed $value): DnsZoneTypeOption => DnsZoneTypeOption::fromArray(self::objectValue($value)), self::listValue($data['types'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_manage_org_providers'] = $this->can_manage_org_providers;
        $data['dns_modes'] = array_map(static fn (DnsManagementModeOption $value) => $value->toArray(), $this->dns_modes);
        $data['org_providers_store_url'] = $this->org_providers_store_url === null ? null : $this->org_providers_store_url;
        $data['org_providers_url'] = $this->org_providers_url === null ? null : $this->org_providers_url;
        $data['providers'] = array_map(static fn (DnsProviderOption $value) => $value->toArray(), $this->providers);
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
