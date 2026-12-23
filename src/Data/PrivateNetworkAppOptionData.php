<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkAppOptionData
{
    public function __construct(
        public string $component_name,
        public string $id,
        public string $name,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            component_name: (string) $data['component_name'],
            id: (string) $data['id'],
            name: (string) $data['name'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['component_name'] = $this->component_name;
        $data['id'] = $this->id;
        $data['name'] = $this->name;

        return $data;
    }
}
