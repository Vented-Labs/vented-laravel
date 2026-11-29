<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TelemetryRequestPoint
{
    public function __construct(
        public int $errors,
        public int $requests,
        public string $timestamp,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            errors: (int) $data['errors'],
            requests: (int) $data['requests'],
            timestamp: (string) $data['timestamp'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['errors'] = $this->errors;
        $data['requests'] = $this->requests;
        $data['timestamp'] = $this->timestamp;

        return $data;
    }
}
