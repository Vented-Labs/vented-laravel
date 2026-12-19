<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TrafficPathData
{
    public function __construct(
        public int $bytes_out,
        public float $error_rate,
        public bool $is_other,
        public ?float $p50_ms,
        public ?float $p95_ms,
        public string $path,
        public int $requests,
        public float $share_percent,
        public int $status_4xx,
        public int $status_5xx,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bytes_out: (int) $data['bytes_out'],
            error_rate: (float) $data['error_rate'],
            is_other: (bool) $data['is_other'],
            p50_ms: $data['p50_ms'] === null ? null : (float) $data['p50_ms'],
            p95_ms: $data['p95_ms'] === null ? null : (float) $data['p95_ms'],
            path: (string) $data['path'],
            requests: (int) $data['requests'],
            share_percent: (float) $data['share_percent'],
            status_4xx: (int) $data['status_4xx'],
            status_5xx: (int) $data['status_5xx'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['bytes_out'] = $this->bytes_out;
        $data['error_rate'] = $this->error_rate;
        $data['is_other'] = $this->is_other;
        $data['p50_ms'] = $this->p50_ms === null ? null : $this->p50_ms;
        $data['p95_ms'] = $this->p95_ms === null ? null : $this->p95_ms;
        $data['path'] = $this->path;
        $data['requests'] = $this->requests;
        $data['share_percent'] = $this->share_percent;
        $data['status_4xx'] = $this->status_4xx;
        $data['status_5xx'] = $this->status_5xx;

        return $data;
    }
}
