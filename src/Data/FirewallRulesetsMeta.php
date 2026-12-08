<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRulesetsMeta
{
    public function __construct(
        public bool $can_create,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_create: (bool) $data['can_create'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_create'] = $this->can_create;

        return $data;
    }
}
