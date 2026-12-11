<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsManagementMode;
use Vented\Enums\DnsProvider;

final readonly class DetectedDnsProviderData
{
    /**
     * @param  list<string>  $nameservers
     */
    public function __construct(
        public ?DnsManagementMode $detected_mode,
        public string $domain,
        public ?string $matched_connection_id,
        public array $nameservers,
        public ?DnsProvider $provider,
        public ?string $provider_label,
        public bool $supports_authenticated_origin_pulls,
        public bool $supports_cache_purge_on_deploy,
        public bool $supports_origin_certificate,
        public bool $supports_recommended_tls_defaults,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            detected_mode: $data['detected_mode'] === null ? null : DnsManagementMode::from((string) $data['detected_mode']),
            domain: (string) $data['domain'],
            matched_connection_id: $data['matched_connection_id'] === null ? null : (string) $data['matched_connection_id'],
            nameservers: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['nameservers'])),
            provider: $data['provider'] === null ? null : DnsProvider::from((string) $data['provider']),
            provider_label: $data['provider_label'] === null ? null : (string) $data['provider_label'],
            supports_authenticated_origin_pulls: (bool) $data['supports_authenticated_origin_pulls'],
            supports_cache_purge_on_deploy: (bool) $data['supports_cache_purge_on_deploy'],
            supports_origin_certificate: (bool) $data['supports_origin_certificate'],
            supports_recommended_tls_defaults: (bool) $data['supports_recommended_tls_defaults'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['detected_mode'] = $this->detected_mode === null ? null : $this->detected_mode->value;
        $data['domain'] = $this->domain;
        $data['matched_connection_id'] = $this->matched_connection_id === null ? null : $this->matched_connection_id;
        $data['nameservers'] = $this->nameservers;
        $data['provider'] = $this->provider === null ? null : $this->provider->value;
        $data['provider_label'] = $this->provider_label === null ? null : $this->provider_label;
        $data['supports_authenticated_origin_pulls'] = $this->supports_authenticated_origin_pulls;
        $data['supports_cache_purge_on_deploy'] = $this->supports_cache_purge_on_deploy;
        $data['supports_origin_certificate'] = $this->supports_origin_certificate;
        $data['supports_recommended_tls_defaults'] = $this->supports_recommended_tls_defaults;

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
