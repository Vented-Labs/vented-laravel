<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StorePushDeviceData
{
    public function __construct(
        public ?string $name,
        public string $platform,
        public string $token,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] === null ? null : (string) $data['name'],
            platform: (string) $data['platform'],
            token: (string) $data['token'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name === null ? null : $this->name;
        $data['platform'] = $this->platform;
        $data['token'] = $this->token;

        return $data;
    }
}
