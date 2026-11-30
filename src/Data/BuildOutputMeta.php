<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BuildOutputMeta
{
    public function __construct(
        public int $after,
        public bool $available,
        public string $build_id,
        public bool $live_available,
        public int $retention_days,
        public bool $running,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            after: (int) $data['after'],
            available: (bool) $data['available'],
            build_id: (string) $data['build_id'],
            live_available: (bool) $data['live_available'],
            retention_days: (int) $data['retention_days'],
            running: (bool) $data['running'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['after'] = $this->after;
        $data['available'] = $this->available;
        $data['build_id'] = $this->build_id;
        $data['live_available'] = $this->live_available;
        $data['retention_days'] = $this->retention_days;
        $data['running'] = $this->running;

        return $data;
    }
}
