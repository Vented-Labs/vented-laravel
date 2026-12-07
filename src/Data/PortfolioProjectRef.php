<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PortfolioProjectRef
{
    public function __construct(
        public string $id,
        public string $name,
        public string $organization_name,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) $data['name'],
            organization_name: (string) $data['organization_name'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['organization_name'] = $this->organization_name;

        return $data;
    }
}
