<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ZoneEdgeSettingsData
{
    public function __construct(
        public ?bool $always_use_https,
        public ?bool $automatic_https_rewrites,
        public ?bool $development_mode,
        public ?int $development_mode_seconds_remaining,
        public bool $editable,
        public bool $meets_recommended_defaults,
        public ?string $min_tls_version,
        public ?string $ssl_mode,
        public bool $ssl_mode_healthy,
        public string $ssl_mode_label,
        public bool $supported,
        public ?string $unavailable_reason,
        public ?bool $under_attack_mode,
        public string $zone_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            always_use_https: $data['always_use_https'] === null ? null : (bool) $data['always_use_https'],
            automatic_https_rewrites: $data['automatic_https_rewrites'] === null ? null : (bool) $data['automatic_https_rewrites'],
            development_mode: $data['development_mode'] === null ? null : (bool) $data['development_mode'],
            development_mode_seconds_remaining: $data['development_mode_seconds_remaining'] === null ? null : (int) $data['development_mode_seconds_remaining'],
            editable: (bool) $data['editable'],
            meets_recommended_defaults: (bool) $data['meets_recommended_defaults'],
            min_tls_version: $data['min_tls_version'] === null ? null : (string) $data['min_tls_version'],
            ssl_mode: $data['ssl_mode'] === null ? null : (string) $data['ssl_mode'],
            ssl_mode_healthy: (bool) $data['ssl_mode_healthy'],
            ssl_mode_label: (string) $data['ssl_mode_label'],
            supported: (bool) $data['supported'],
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
            under_attack_mode: $data['under_attack_mode'] === null ? null : (bool) $data['under_attack_mode'],
            zone_id: (string) $data['zone_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['always_use_https'] = $this->always_use_https === null ? null : $this->always_use_https;
        $data['automatic_https_rewrites'] = $this->automatic_https_rewrites === null ? null : $this->automatic_https_rewrites;
        $data['development_mode'] = $this->development_mode === null ? null : $this->development_mode;
        $data['development_mode_seconds_remaining'] = $this->development_mode_seconds_remaining === null ? null : $this->development_mode_seconds_remaining;
        $data['editable'] = $this->editable;
        $data['meets_recommended_defaults'] = $this->meets_recommended_defaults;
        $data['min_tls_version'] = $this->min_tls_version === null ? null : $this->min_tls_version;
        $data['ssl_mode'] = $this->ssl_mode === null ? null : $this->ssl_mode;
        $data['ssl_mode_healthy'] = $this->ssl_mode_healthy;
        $data['ssl_mode_label'] = $this->ssl_mode_label;
        $data['supported'] = $this->supported;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;
        $data['under_attack_mode'] = $this->under_attack_mode === null ? null : $this->under_attack_mode;
        $data['zone_id'] = $this->zone_id;

        return $data;
    }
}
