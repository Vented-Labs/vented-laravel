<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BlockStorageUsageBreakdown
{
    public function __construct(
        public int $builds_bytes,
        public string $measured_at,
        public int $other_bytes,
        public int $shared_bytes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            builds_bytes: (int) $data['builds_bytes'],
            measured_at: (string) $data['measured_at'],
            other_bytes: (int) $data['other_bytes'],
            shared_bytes: (int) $data['shared_bytes'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['builds_bytes'] = $this->builds_bytes;
        $data['measured_at'] = $this->measured_at;
        $data['other_bytes'] = $this->other_bytes;
        $data['shared_bytes'] = $this->shared_bytes;

        return $data;
    }
}
