<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsManagementMode;
use Vented\Enums\DnsProvider;
use Vented\Enums\DomainType;

final readonly class DnsZoneData
{
    public function __construct(
        public bool $authenticated_origin_pulls_enabled,
        public bool $authenticated_origin_pulls_opted_out,
        public int $bindings_count,
        public ?DnsZoneBoundTo $bound_to,
        public DnsManagementMode $dns_mode,
        public ?DnsProvider $dns_provider,
        public ?string $dns_provider_connection_id,
        public ?string $dns_provider_icon,
        public string $dns_provider_label,
        public string $domain,
        public ?string $external_zone_id,
        public string $id,
        public ?string $provider_synced_at,
        public int $records_count,
        public ?StatusData $status,
        public DomainType $type,
        public bool $verified,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            authenticated_origin_pulls_enabled: (bool) $data['authenticated_origin_pulls_enabled'],
            authenticated_origin_pulls_opted_out: (bool) $data['authenticated_origin_pulls_opted_out'],
            bindings_count: (int) $data['bindings_count'],
            bound_to: $data['bound_to'] === null ? null : DnsZoneBoundTo::fromArray(self::objectValue($data['bound_to'])),
            dns_mode: DnsManagementMode::from((string) $data['dns_mode']),
            dns_provider: $data['dns_provider'] === null ? null : DnsProvider::from((string) $data['dns_provider']),
            dns_provider_connection_id: $data['dns_provider_connection_id'] === null ? null : (string) $data['dns_provider_connection_id'],
            dns_provider_icon: $data['dns_provider_icon'] === null ? null : (string) $data['dns_provider_icon'],
            dns_provider_label: (string) $data['dns_provider_label'],
            domain: (string) $data['domain'],
            external_zone_id: $data['external_zone_id'] === null ? null : (string) $data['external_zone_id'],
            id: (string) $data['id'],
            provider_synced_at: $data['provider_synced_at'] === null ? null : (string) $data['provider_synced_at'],
            records_count: (int) $data['records_count'],
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
            type: DomainType::from((string) $data['type']),
            verified: (bool) $data['verified'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['authenticated_origin_pulls_enabled'] = $this->authenticated_origin_pulls_enabled;
        $data['authenticated_origin_pulls_opted_out'] = $this->authenticated_origin_pulls_opted_out;
        $data['bindings_count'] = $this->bindings_count;
        $data['bound_to'] = $this->bound_to === null ? null : $this->bound_to->toArray();
        $data['dns_mode'] = $this->dns_mode->value;
        $data['dns_provider'] = $this->dns_provider === null ? null : $this->dns_provider->value;
        $data['dns_provider_connection_id'] = $this->dns_provider_connection_id === null ? null : $this->dns_provider_connection_id;
        $data['dns_provider_icon'] = $this->dns_provider_icon === null ? null : $this->dns_provider_icon;
        $data['dns_provider_label'] = $this->dns_provider_label;
        $data['domain'] = $this->domain;
        $data['external_zone_id'] = $this->external_zone_id === null ? null : $this->external_zone_id;
        $data['id'] = $this->id;
        $data['provider_synced_at'] = $this->provider_synced_at === null ? null : $this->provider_synced_at;
        $data['records_count'] = $this->records_count;
        $data['status'] = $this->status === null ? null : $this->status->toArray();
        $data['type'] = $this->type->value;
        $data['verified'] = $this->verified;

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
}
