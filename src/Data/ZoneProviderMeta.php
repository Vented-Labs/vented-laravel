<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ZoneProviderMeta
{
    /**
     * @param  list<DnsProviderConnectionRef>  $available_connections
     */
    public function __construct(
        public ?AuthenticatedOriginPullsData $aop,
        public array $available_connections,
        public bool $can_issue_origin_cert,
        public bool $can_manage_aop,
        public bool $can_manage_edge_settings,
        public bool $can_manage_org_providers,
        public bool $can_purge_cache,
        public bool $can_sync,
        public bool $can_toggle_proxy,
        public ?DnsProviderConnectionRef $connection,
        public ?string $dashboard_url,
        public ?ZoneEmailSyncSummaryData $email_sending,
        public ?string $external_zone_id,
        public bool $linked,
        public ?string $org_providers_store_url,
        public ?string $org_providers_url,
        public ?OriginCertificateSummaryData $origin_certificate,
        public bool $purge_cache_on_deploy,
        public ?string $serving_locked_reason,
        public ?string $ssl_mode,
        public ?string $ssl_mode_warning,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            aop: $data['aop'] === null ? null : AuthenticatedOriginPullsData::fromArray(self::objectValue($data['aop'])),
            available_connections: array_map(static fn (mixed $value): DnsProviderConnectionRef => DnsProviderConnectionRef::fromArray(self::objectValue($value)), self::listValue($data['available_connections'])),
            can_issue_origin_cert: (bool) $data['can_issue_origin_cert'],
            can_manage_aop: (bool) $data['can_manage_aop'],
            can_manage_edge_settings: (bool) $data['can_manage_edge_settings'],
            can_manage_org_providers: (bool) $data['can_manage_org_providers'],
            can_purge_cache: (bool) $data['can_purge_cache'],
            can_sync: (bool) $data['can_sync'],
            can_toggle_proxy: (bool) $data['can_toggle_proxy'],
            connection: $data['connection'] === null ? null : DnsProviderConnectionRef::fromArray(self::objectValue($data['connection'])),
            dashboard_url: $data['dashboard_url'] === null ? null : (string) $data['dashboard_url'],
            email_sending: $data['email_sending'] === null ? null : ZoneEmailSyncSummaryData::fromArray(self::objectValue($data['email_sending'])),
            external_zone_id: $data['external_zone_id'] === null ? null : (string) $data['external_zone_id'],
            linked: (bool) $data['linked'],
            org_providers_store_url: $data['org_providers_store_url'] === null ? null : (string) $data['org_providers_store_url'],
            org_providers_url: $data['org_providers_url'] === null ? null : (string) $data['org_providers_url'],
            origin_certificate: $data['origin_certificate'] === null ? null : OriginCertificateSummaryData::fromArray(self::objectValue($data['origin_certificate'])),
            purge_cache_on_deploy: (bool) $data['purge_cache_on_deploy'],
            serving_locked_reason: $data['serving_locked_reason'] === null ? null : (string) $data['serving_locked_reason'],
            ssl_mode: $data['ssl_mode'] === null ? null : (string) $data['ssl_mode'],
            ssl_mode_warning: $data['ssl_mode_warning'] === null ? null : (string) $data['ssl_mode_warning'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['aop'] = $this->aop === null ? null : $this->aop->toArray();
        $data['available_connections'] = array_map(static fn (DnsProviderConnectionRef $value) => $value->toArray(), $this->available_connections);
        $data['can_issue_origin_cert'] = $this->can_issue_origin_cert;
        $data['can_manage_aop'] = $this->can_manage_aop;
        $data['can_manage_edge_settings'] = $this->can_manage_edge_settings;
        $data['can_manage_org_providers'] = $this->can_manage_org_providers;
        $data['can_purge_cache'] = $this->can_purge_cache;
        $data['can_sync'] = $this->can_sync;
        $data['can_toggle_proxy'] = $this->can_toggle_proxy;
        $data['connection'] = $this->connection === null ? null : $this->connection->toArray();
        $data['dashboard_url'] = $this->dashboard_url === null ? null : $this->dashboard_url;
        $data['email_sending'] = $this->email_sending === null ? null : $this->email_sending->toArray();
        $data['external_zone_id'] = $this->external_zone_id === null ? null : $this->external_zone_id;
        $data['linked'] = $this->linked;
        $data['org_providers_store_url'] = $this->org_providers_store_url === null ? null : $this->org_providers_store_url;
        $data['org_providers_url'] = $this->org_providers_url === null ? null : $this->org_providers_url;
        $data['origin_certificate'] = $this->origin_certificate === null ? null : $this->origin_certificate->toArray();
        $data['purge_cache_on_deploy'] = $this->purge_cache_on_deploy;
        $data['serving_locked_reason'] = $this->serving_locked_reason === null ? null : $this->serving_locked_reason;
        $data['ssl_mode'] = $this->ssl_mode === null ? null : $this->ssl_mode;
        $data['ssl_mode_warning'] = $this->ssl_mode_warning === null ? null : $this->ssl_mode_warning;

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
