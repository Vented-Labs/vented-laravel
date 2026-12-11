<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppDeployStatsData
{
    public function __construct(
        public int $failed,
        public ?int $median_seconds,
        public int $succeeded,
        public ?float $success_rate,
        public int $total,
        public ?int $usual_seconds,
        public int $window_days,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            failed: (int) $data['failed'],
            median_seconds: $data['median_seconds'] === null ? null : (int) $data['median_seconds'],
            succeeded: (int) $data['succeeded'],
            success_rate: $data['success_rate'] === null ? null : (float) $data['success_rate'],
            total: (int) $data['total'],
            usual_seconds: $data['usual_seconds'] === null ? null : (int) $data['usual_seconds'],
            window_days: (int) $data['window_days'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['failed'] = $this->failed;
        $data['median_seconds'] = $this->median_seconds === null ? null : $this->median_seconds;
        $data['succeeded'] = $this->succeeded;
        $data['success_rate'] = $this->success_rate === null ? null : $this->success_rate;
        $data['total'] = $this->total;
        $data['usual_seconds'] = $this->usual_seconds === null ? null : $this->usual_seconds;
        $data['window_days'] = $this->window_days;

        return $data;
    }
}
