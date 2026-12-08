<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallCategoryCountData
{
    public function __construct(
        public int $count,
        public string $id,
        public string $label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) $data['count'],
            id: (string) $data['id'],
            label: (string) $data['label'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['count'] = $this->count;
        $data['id'] = $this->id;
        $data['label'] = $this->label;

        return $data;
    }
}
