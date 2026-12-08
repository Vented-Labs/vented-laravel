<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ProjectDiskData
{
    public function __construct(
        public ?int $limit_gb,
        public int $used_gb,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            limit_gb: $data['limit_gb'] === null ? null : (int) $data['limit_gb'],
            used_gb: (int) $data['used_gb'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['limit_gb'] = $this->limit_gb === null ? null : $this->limit_gb;
        $data['used_gb'] = $this->used_gb;

        return $data;
    }
}
