<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkIngressRouteData
{
    public function __construct(
        public string $app_id,
        public ?string $app_name,
        public string $id,
        public ?string $path,
        public string $protocol,
        public ?string $provider_label,
        public int $tailnet_port,
        public ?string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_id: (string) $data['app_id'],
            app_name: $data['app_name'] === null ? null : (string) $data['app_name'],
            id: (string) $data['id'],
            path: $data['path'] === null ? null : (string) $data['path'],
            protocol: (string) $data['protocol'],
            provider_label: $data['provider_label'] === null ? null : (string) $data['provider_label'],
            tailnet_port: (int) $data['tailnet_port'],
            url: $data['url'] === null ? null : (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_id'] = $this->app_id;
        $data['app_name'] = $this->app_name === null ? null : $this->app_name;
        $data['id'] = $this->id;
        $data['path'] = $this->path === null ? null : $this->path;
        $data['protocol'] = $this->protocol;
        $data['provider_label'] = $this->provider_label === null ? null : $this->provider_label;
        $data['tailnet_port'] = $this->tailnet_port;
        $data['url'] = $this->url === null ? null : $this->url;

        return $data;
    }
}
