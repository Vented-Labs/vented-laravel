<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRefOption
{
    public function __construct(
        public string $category,
        public bool $critical,
        public string $ref,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            category: (string) $data['category'],
            critical: (bool) $data['critical'],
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
        $data['critical'] = $this->critical;
        $data['ref'] = $this->ref;

        return $data;
    }
}
