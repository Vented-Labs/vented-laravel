<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsManagementMode;
use Vented\OptionalValue;

final readonly class UpdateZoneData
{
    public function __construct(
        public DnsManagementMode|OptionalValue $dns_mode = OptionalValue::Missing,
        public string|null|OptionalValue $dns_provider_connection_id = OptionalValue::Missing,
        public string|null|OptionalValue $external_zone_id = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            dns_mode: array_key_exists('dns_mode', $data) ? DnsManagementMode::from((string) $data['dns_mode']) : OptionalValue::Missing,
            dns_provider_connection_id: array_key_exists('dns_provider_connection_id', $data) ? $data['dns_provider_connection_id'] === null ? null : (string) $data['dns_provider_connection_id'] : OptionalValue::Missing,
            external_zone_id: array_key_exists('external_zone_id', $data) ? $data['external_zone_id'] === null ? null : (string) $data['external_zone_id'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->dns_mode !== OptionalValue::Missing) {
            $data['dns_mode'] = $this->dns_mode->value;
        }
        if ($this->dns_provider_connection_id !== OptionalValue::Missing) {
            $data['dns_provider_connection_id'] = $this->dns_provider_connection_id === null ? null : $this->dns_provider_connection_id;
        }
        if ($this->external_zone_id !== OptionalValue::Missing) {
            $data['external_zone_id'] = $this->external_zone_id === null ? null : $this->external_zone_id;
        }

        return $data;
    }
}
