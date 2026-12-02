<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ServiceBackupData
{
    public function __construct(
        public string $id,
        public int $size_bytes,
        public string $size_for_humans,
        public string $taken_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            size_bytes: (int) $data['size_bytes'],
            size_for_humans: (string) $data['size_for_humans'],
            taken_at: (string) $data['taken_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['size_bytes'] = $this->size_bytes;
        $data['size_for_humans'] = $this->size_for_humans;
        $data['taken_at'] = $this->taken_at;

        return $data;
    }
}
