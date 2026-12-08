<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StoreFirewallRulesetData
{
    public function __construct(
        public ?string $description,
        public string $name,
        public ?string $source,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: $data['description'] === null ? null : (string) $data['description'],
            name: (string) $data['name'],
            source: $data['source'] === null ? null : (string) $data['source'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['description'] = $this->description === null ? null : $this->description;
        $data['name'] = $this->name;
        $data['source'] = $this->source === null ? null : $this->source;

        return $data;
    }
}
