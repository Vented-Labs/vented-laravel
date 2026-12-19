<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BuildOutputMeta
{
    public function __construct(
        public int $after,
        public bool $available,
        public string $build_id,
        public ?string $error_message,
        public bool $live_available,
        public ?string $queued_reason_description,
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
            error_message: $data['error_message'] === null ? null : (string) $data['error_message'],
            live_available: (bool) $data['live_available'],
            queued_reason_description: $data['queued_reason_description'] === null ? null : (string) $data['queued_reason_description'],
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
        $data['error_message'] = $this->error_message === null ? null : $this->error_message;
        $data['live_available'] = $this->live_available;
        $data['queued_reason_description'] = $this->queued_reason_description === null ? null : $this->queued_reason_description;
        $data['retention_days'] = $this->retention_days;
        $data['running'] = $this->running;

        return $data;
    }
}
