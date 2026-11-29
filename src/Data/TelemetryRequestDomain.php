<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TelemetryRequestDomain
{
    public function __construct(
        public string $binding_id,
        public string $hostname,
        public int $last_hour,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            binding_id: (string) $data['binding_id'],
            hostname: (string) $data['hostname'],
            last_hour: (int) $data['last_hour'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['binding_id'] = $this->binding_id;
        $data['hostname'] = $this->hostname;
        $data['last_hour'] = $this->last_hour;

        return $data;
    }
}
