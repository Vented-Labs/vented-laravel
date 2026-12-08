<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRuleCountData
{
    public function __construct(
        public string $category,
        public int $count,
        public string $ref,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            category: (string) $data['category'],
            count: (int) $data['count'],
            ref: (string) $data['ref'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['category'] = $this->category;
        $data['count'] = $this->count;
        $data['ref'] = $this->ref;

        return $data;
    }
}
