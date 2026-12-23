<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class UpdatePrivateNetworkData
{
    /**
     * @param  list<array<string, mixed>>|null  $egress_services
     * @param  list<array<string, mixed>>|null  $ingress_routes
     * @param  list<string>|null  $tags
     */
    public function __construct(
        public ?string $cloudflare_connection_id,
        public ?string $credential,
        public ?array $egress_services,
        public ?bool $enabled,
        public ?string $exit_node,
        public ?string $hostname,
        public ?bool $ingress_enabled,
        public ?array $ingress_routes,
        public ?string $provider,
        public ?bool $route_app_egress,
        public ?array $tags,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            cloudflare_connection_id: $data['cloudflare_connection_id'] === null ? null : (string) $data['cloudflare_connection_id'],
            credential: $data['credential'] === null ? null : (string) $data['credential'],
            egress_services: $data['egress_services'] === null ? null : array_map(static fn (mixed $value): array => self::objectValue($value), self::listValue($data['egress_services'])),
            enabled: $data['enabled'] === null ? null : (bool) $data['enabled'],
            exit_node: $data['exit_node'] === null ? null : (string) $data['exit_node'],
            hostname: $data['hostname'] === null ? null : (string) $data['hostname'],
            ingress_enabled: $data['ingress_enabled'] === null ? null : (bool) $data['ingress_enabled'],
            ingress_routes: $data['ingress_routes'] === null ? null : array_map(static fn (mixed $value): array => self::objectValue($value), self::listValue($data['ingress_routes'])),
            provider: $data['provider'] === null ? null : (string) $data['provider'],
            route_app_egress: $data['route_app_egress'] === null ? null : (bool) $data['route_app_egress'],
            tags: $data['tags'] === null ? null : array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['tags'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['cloudflare_connection_id'] = $this->cloudflare_connection_id === null ? null : $this->cloudflare_connection_id;
        $data['credential'] = $this->credential === null ? null : $this->credential;
        $data['egress_services'] = $this->egress_services === null ? null : $this->egress_services;
        $data['enabled'] = $this->enabled === null ? null : $this->enabled;
        $data['exit_node'] = $this->exit_node === null ? null : $this->exit_node;
        $data['hostname'] = $this->hostname === null ? null : $this->hostname;
        $data['ingress_enabled'] = $this->ingress_enabled === null ? null : $this->ingress_enabled;
        $data['ingress_routes'] = $this->ingress_routes === null ? null : $this->ingress_routes;
        $data['provider'] = $this->provider === null ? null : $this->provider;
        $data['route_app_egress'] = $this->route_app_egress === null ? null : $this->route_app_egress;
        $data['tags'] = $this->tags === null ? null : $this->tags;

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
