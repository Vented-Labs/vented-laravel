<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PushDeviceData
{
    public function __construct(
        public string $created_at,
        public string $id,
        public ?string $last_seen_at,
        public ?string $name,
        public string $platform,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            created_at: (string) $data['created_at'],
            id: (string) $data['id'],
            last_seen_at: $data['last_seen_at'] === null ? null : (string) $data['last_seen_at'],
            name: $data['name'] === null ? null : (string) $data['name'],
            platform: (string) $data['platform'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['created_at'] = $this->created_at;
        $data['id'] = $this->id;
        $data['last_seen_at'] = $this->last_seen_at === null ? null : $this->last_seen_at;
        $data['name'] = $this->name === null ? null : $this->name;
        $data['platform'] = $this->platform;

        return $data;
    }
}
