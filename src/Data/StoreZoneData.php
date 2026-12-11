<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsManagementMode;
use Vented\Enums\DomainType;
use Vented\OptionalValue;

final readonly class StoreZoneData
{
    public function __construct(
        public bool $apply_recommended_tls_defaults,
        public string $domain,
        public bool $enable_authenticated_origin_pulls,
        public bool $install_origin_certificate,
        public bool $purge_cache_on_deploy,
        public DnsManagementMode|OptionalValue $dns_mode = OptionalValue::Missing,
        public string|null|OptionalValue $dns_provider_connection_id = OptionalValue::Missing,
        public string|null|OptionalValue $external_zone_id = OptionalValue::Missing,
        public DomainType|OptionalValue $type = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            apply_recommended_tls_defaults: (bool) $data['apply_recommended_tls_defaults'],
            domain: (string) $data['domain'],
            enable_authenticated_origin_pulls: (bool) $data['enable_authenticated_origin_pulls'],
            install_origin_certificate: (bool) $data['install_origin_certificate'],
            purge_cache_on_deploy: (bool) $data['purge_cache_on_deploy'],
            dns_mode: array_key_exists('dns_mode', $data) ? DnsManagementMode::from((string) $data['dns_mode']) : OptionalValue::Missing,
            dns_provider_connection_id: array_key_exists('dns_provider_connection_id', $data) ? $data['dns_provider_connection_id'] === null ? null : (string) $data['dns_provider_connection_id'] : OptionalValue::Missing,
            external_zone_id: array_key_exists('external_zone_id', $data) ? $data['external_zone_id'] === null ? null : (string) $data['external_zone_id'] : OptionalValue::Missing,
            type: array_key_exists('type', $data) ? DomainType::from((string) $data['type']) : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['apply_recommended_tls_defaults'] = $this->apply_recommended_tls_defaults;
        $data['domain'] = $this->domain;
        $data['enable_authenticated_origin_pulls'] = $this->enable_authenticated_origin_pulls;
        $data['install_origin_certificate'] = $this->install_origin_certificate;
        $data['purge_cache_on_deploy'] = $this->purge_cache_on_deploy;
        if ($this->dns_mode !== OptionalValue::Missing) {
            $data['dns_mode'] = $this->dns_mode->value;
        }
        if ($this->dns_provider_connection_id !== OptionalValue::Missing) {
            $data['dns_provider_connection_id'] = $this->dns_provider_connection_id === null ? null : $this->dns_provider_connection_id;
        }
        if ($this->external_zone_id !== OptionalValue::Missing) {
            $data['external_zone_id'] = $this->external_zone_id === null ? null : $this->external_zone_id;
        }
        if ($this->type !== OptionalValue::Missing) {
            $data['type'] = $this->type->value;
        }

        return $data;
    }
}
