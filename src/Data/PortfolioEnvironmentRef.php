<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\EnvironmentType;

final readonly class PortfolioEnvironmentRef
{
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
        public EnvironmentType $type,
        public string $type_label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) $data['name'],
            slug: (string) $data['slug'],
            type: EnvironmentType::from((string) $data['type']),
            type_label: (string) $data['type_label'],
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
        $data['slug'] = $this->slug;
        $data['type'] = $this->type->value;
        $data['type_label'] = $this->type_label;

        return $data;
    }
}
