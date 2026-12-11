<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateZoneEdgeSettingsData
{
    public function __construct(
        public bool|OptionalValue $always_use_https = OptionalValue::Missing,
        public bool|OptionalValue $apply_recommended_defaults = OptionalValue::Missing,
        public bool|OptionalValue $automatic_https_rewrites = OptionalValue::Missing,
        public bool|OptionalValue $development_mode = OptionalValue::Missing,
        public string|OptionalValue $min_tls_version = OptionalValue::Missing,
        public string|OptionalValue $ssl_mode = OptionalValue::Missing,
        public bool|OptionalValue $under_attack_mode = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            always_use_https: array_key_exists('always_use_https', $data) ? (bool) $data['always_use_https'] : OptionalValue::Missing,
            apply_recommended_defaults: array_key_exists('apply_recommended_defaults', $data) ? (bool) $data['apply_recommended_defaults'] : OptionalValue::Missing,
            automatic_https_rewrites: array_key_exists('automatic_https_rewrites', $data) ? (bool) $data['automatic_https_rewrites'] : OptionalValue::Missing,
            development_mode: array_key_exists('development_mode', $data) ? (bool) $data['development_mode'] : OptionalValue::Missing,
            min_tls_version: array_key_exists('min_tls_version', $data) ? (string) $data['min_tls_version'] : OptionalValue::Missing,
            ssl_mode: array_key_exists('ssl_mode', $data) ? (string) $data['ssl_mode'] : OptionalValue::Missing,
            under_attack_mode: array_key_exists('under_attack_mode', $data) ? (bool) $data['under_attack_mode'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->always_use_https !== OptionalValue::Missing) {
            $data['always_use_https'] = $this->always_use_https;
        }
        if ($this->apply_recommended_defaults !== OptionalValue::Missing) {
            $data['apply_recommended_defaults'] = $this->apply_recommended_defaults;
        }
        if ($this->automatic_https_rewrites !== OptionalValue::Missing) {
            $data['automatic_https_rewrites'] = $this->automatic_https_rewrites;
        }
        if ($this->development_mode !== OptionalValue::Missing) {
            $data['development_mode'] = $this->development_mode;
        }
        if ($this->min_tls_version !== OptionalValue::Missing) {
            $data['min_tls_version'] = $this->min_tls_version;
        }
        if ($this->ssl_mode !== OptionalValue::Missing) {
            $data['ssl_mode'] = $this->ssl_mode;
        }
        if ($this->under_attack_mode !== OptionalValue::Missing) {
            $data['under_attack_mode'] = $this->under_attack_mode;
        }

        return $data;
    }
}
