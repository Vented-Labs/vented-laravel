<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppCatalogSection
{
    public function __construct(
        public string $description,
        public string $id,
        public string $name,
        public int $order,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: (string) $data['description'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            order: (int) $data['order'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['description'] = $this->description;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['order'] = $this->order;

        return $data;
    }
}
