<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ServiceBackupPolicy
{
    public function __construct(
        public int $retention_days,
        public string $schedule,
        public string $schedule_label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            retention_days: (int) $data['retention_days'],
            schedule: (string) $data['schedule'],
            schedule_label: (string) $data['schedule_label'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['retention_days'] = $this->retention_days;
        $data['schedule'] = $this->schedule;
        $data['schedule_label'] = $this->schedule_label;

        return $data;
    }
}
