<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkConnectionData
{
    /**
     * @param  list<PrivateNetworkEgressServiceData>  $egress_services
     * @param  list<PrivateNetworkIngressRouteData>  $ingress_routes
     * @param  list<string>  $network_ips
     * @param  list<string>  $tags
     */
    public function __construct(
        public bool $available,
        public ?string $credential_expires_at,
        public ?string $credential_updated_at,
        public string $default_hostname,
        public ?string $dns_name,
        public array $egress_services,
        public bool $enabled,
        public ?string $error_message,
        public ?string $exit_node,
        public bool $exit_node_active,
        public bool $exit_node_online,
        public bool $has_credential,
        public ?string $hostname,
        public ?string $http_proxy,
        public string $id,
        public bool $ingress_enabled,
        public array $ingress_routes,
        public array $network_ips,
        public ?string $network_name,
        public ?string $node_name,
        public int $peers_reachable,
        public ?string $provider,
        public ?string $provider_label,
        public bool $route_app_egress,
        public ?string $socks_proxy,
        public StatusData $status,
        public array $tags,
        public ?string $unavailable_reason,
        public ?string $updated_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            available: (bool) $data['available'],
            credential_expires_at: $data['credential_expires_at'] === null ? null : (string) $data['credential_expires_at'],
            credential_updated_at: $data['credential_updated_at'] === null ? null : (string) $data['credential_updated_at'],
            default_hostname: (string) $data['default_hostname'],
            dns_name: $data['dns_name'] === null ? null : (string) $data['dns_name'],
            egress_services: array_map(static fn (mixed $value): PrivateNetworkEgressServiceData => PrivateNetworkEgressServiceData::fromArray(self::objectValue($value)), self::listValue($data['egress_services'])),
            enabled: (bool) $data['enabled'],
            error_message: $data['error_message'] === null ? null : (string) $data['error_message'],
            exit_node: $data['exit_node'] === null ? null : (string) $data['exit_node'],
            exit_node_active: (bool) $data['exit_node_active'],
            exit_node_online: (bool) $data['exit_node_online'],
            has_credential: (bool) $data['has_credential'],
            hostname: $data['hostname'] === null ? null : (string) $data['hostname'],
            http_proxy: $data['http_proxy'] === null ? null : (string) $data['http_proxy'],
            id: (string) $data['id'],
            ingress_enabled: (bool) $data['ingress_enabled'],
            ingress_routes: array_map(static fn (mixed $value): PrivateNetworkIngressRouteData => PrivateNetworkIngressRouteData::fromArray(self::objectValue($value)), self::listValue($data['ingress_routes'])),
            network_ips: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['network_ips'])),
            network_name: $data['network_name'] === null ? null : (string) $data['network_name'],
            node_name: $data['node_name'] === null ? null : (string) $data['node_name'],
            peers_reachable: (int) $data['peers_reachable'],
            provider: $data['provider'] === null ? null : (string) $data['provider'],
            provider_label: $data['provider_label'] === null ? null : (string) $data['provider_label'],
            route_app_egress: (bool) $data['route_app_egress'],
            socks_proxy: $data['socks_proxy'] === null ? null : (string) $data['socks_proxy'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            tags: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['tags'])),
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
            updated_at: $data['updated_at'] === null ? null : (string) $data['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['available'] = $this->available;
        $data['credential_expires_at'] = $this->credential_expires_at === null ? null : $this->credential_expires_at;
        $data['credential_updated_at'] = $this->credential_updated_at === null ? null : $this->credential_updated_at;
        $data['default_hostname'] = $this->default_hostname;
        $data['dns_name'] = $this->dns_name === null ? null : $this->dns_name;
        $data['egress_services'] = array_map(static fn (PrivateNetworkEgressServiceData $value) => $value->toArray(), $this->egress_services);
        $data['enabled'] = $this->enabled;
        $data['error_message'] = $this->error_message === null ? null : $this->error_message;
        $data['exit_node'] = $this->exit_node === null ? null : $this->exit_node;
        $data['exit_node_active'] = $this->exit_node_active;
        $data['exit_node_online'] = $this->exit_node_online;
        $data['has_credential'] = $this->has_credential;
        $data['hostname'] = $this->hostname === null ? null : $this->hostname;
        $data['http_proxy'] = $this->http_proxy === null ? null : $this->http_proxy;
        $data['id'] = $this->id;
        $data['ingress_enabled'] = $this->ingress_enabled;
        $data['ingress_routes'] = array_map(static fn (PrivateNetworkIngressRouteData $value) => $value->toArray(), $this->ingress_routes);
        $data['network_ips'] = $this->network_ips;
        $data['network_name'] = $this->network_name === null ? null : $this->network_name;
        $data['node_name'] = $this->node_name === null ? null : $this->node_name;
        $data['peers_reachable'] = $this->peers_reachable;
        $data['provider'] = $this->provider === null ? null : $this->provider;
        $data['provider_label'] = $this->provider_label === null ? null : $this->provider_label;
        $data['route_app_egress'] = $this->route_app_egress;
        $data['socks_proxy'] = $this->socks_proxy === null ? null : $this->socks_proxy;
        $data['status'] = $this->status->toArray();
        $data['tags'] = $this->tags;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;
        $data['updated_at'] = $this->updated_at === null ? null : $this->updated_at;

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
