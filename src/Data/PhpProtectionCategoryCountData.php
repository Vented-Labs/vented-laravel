<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PhpProtectionCategoryCountData
{
    public function __construct(
        public int $blocked,
        public string $category,
        public int $would_block,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            blocked: (int) $data['blocked'],
            category: (string) $data['category'],
            would_block: (int) $data['would_block'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['blocked'] = $this->blocked;
        $data['category'] = $this->category;
        $data['would_block'] = $this->would_block;

        return $data;
    }
}
