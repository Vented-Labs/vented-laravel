<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ProjectSecurityMeta
{
    public function __construct(
        public bool $can_update,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update: (bool) $data['can_update'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update'] = $this->can_update;

        return $data;
    }
}
