<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkEgressServiceData
{
    public function __construct(
        public ?string $error,
        public string $id,
        public string $local_endpoint,
        public int $local_port,
        public string $name,
        public string $target_host,
        public int $target_port,
        public bool $up,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            error: $data['error'] === null ? null : (string) $data['error'],
            id: (string) $data['id'],
            local_endpoint: (string) $data['local_endpoint'],
            local_port: (int) $data['local_port'],
            name: (string) $data['name'],
            target_host: (string) $data['target_host'],
            target_port: (int) $data['target_port'],
            up: (bool) $data['up'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['error'] = $this->error === null ? null : $this->error;
        $data['id'] = $this->id;
        $data['local_endpoint'] = $this->local_endpoint;
        $data['local_port'] = $this->local_port;
        $data['name'] = $this->name;
        $data['target_host'] = $this->target_host;
        $data['target_port'] = $this->target_port;
        $data['up'] = $this->up;

        return $data;
    }
}
