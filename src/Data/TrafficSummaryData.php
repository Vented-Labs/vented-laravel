<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TrafficSummaryData
{
    public function __construct(
        public int $bytes_in,
        public int $bytes_out,
        public float $error_rate,
        public ?float $p50_ms,
        public ?float $p95_ms,
        public int $requests,
        public int $status_2xx,
        public int $status_3xx,
        public int $status_4xx,
        public int $status_5xx,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bytes_in: (int) $data['bytes_in'],
            bytes_out: (int) $data['bytes_out'],
            error_rate: (float) $data['error_rate'],
            p50_ms: $data['p50_ms'] === null ? null : (float) $data['p50_ms'],
            p95_ms: $data['p95_ms'] === null ? null : (float) $data['p95_ms'],
            requests: (int) $data['requests'],
            status_2xx: (int) $data['status_2xx'],
            status_3xx: (int) $data['status_3xx'],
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
        $data['bytes_in'] = $this->bytes_in;
        $data['bytes_out'] = $this->bytes_out;
        $data['error_rate'] = $this->error_rate;
        $data['p50_ms'] = $this->p50_ms === null ? null : $this->p50_ms;
        $data['p95_ms'] = $this->p95_ms === null ? null : $this->p95_ms;
        $data['requests'] = $this->requests;
        $data['status_2xx'] = $this->status_2xx;
        $data['status_3xx'] = $this->status_3xx;
        $data['status_4xx'] = $this->status_4xx;
        $data['status_5xx'] = $this->status_5xx;

        return $data;
    }
}
