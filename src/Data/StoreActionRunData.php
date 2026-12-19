<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StoreActionRunData
{
    public function __construct(
        public string $builtin,
        public ?string $discovery_id,
        public string $key,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            builtin: (string) $data['builtin'],
            discovery_id: $data['discovery_id'] === null ? null : (string) $data['discovery_id'],
            key: (string) $data['key'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['builtin'] = $this->builtin;
        $data['discovery_id'] = $this->discovery_id === null ? null : $this->discovery_id;
        $data['key'] = $this->key;

        return $data;
    }
}
