<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class UpdateGitSyncData
{
    public function __construct(
        public bool $enabled,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            enabled: (bool) $data['enabled'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['enabled'] = $this->enabled;

        return $data;
    }
}
