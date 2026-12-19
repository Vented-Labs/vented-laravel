<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TransferBreakdownItemData
{
    public function __construct(
        public int $bytes,
        public ?string $environment_slug,
        public string $id,
        public string $kind,
        public ?string $name,
        public bool $removed,
        public ?string $service_type,
        public float $share_percent,
        public ?string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bytes: (int) $data['bytes'],
            environment_slug: $data['environment_slug'] === null ? null : (string) $data['environment_slug'],
            id: (string) $data['id'],
            kind: (string) $data['kind'],
            name: $data['name'] === null ? null : (string) $data['name'],
            removed: (bool) $data['removed'],
            service_type: $data['service_type'] === null ? null : (string) $data['service_type'],
            share_percent: (float) $data['share_percent'],
            url: $data['url'] === null ? null : (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['bytes'] = $this->bytes;
        $data['environment_slug'] = $this->environment_slug === null ? null : $this->environment_slug;
        $data['id'] = $this->id;
        $data['kind'] = $this->kind;
        $data['name'] = $this->name === null ? null : $this->name;
        $data['removed'] = $this->removed;
        $data['service_type'] = $this->service_type === null ? null : $this->service_type;
        $data['share_percent'] = $this->share_percent;
        $data['url'] = $this->url === null ? null : $this->url;

        return $data;
    }
}
