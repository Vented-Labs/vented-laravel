<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class UpdateZoneCachePurgeData
{
    public function __construct(
        public bool $purge_cache_on_deploy,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            purge_cache_on_deploy: (bool) $data['purge_cache_on_deploy'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['purge_cache_on_deploy'] = $this->purge_cache_on_deploy;

        return $data;
    }
}
