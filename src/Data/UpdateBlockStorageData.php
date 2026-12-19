<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class UpdateBlockStorageData
{
    public function __construct(
        public int $size_gb,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            size_gb: (int) $data['size_gb'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['size_gb'] = $this->size_gb;

        return $data;
    }
}
