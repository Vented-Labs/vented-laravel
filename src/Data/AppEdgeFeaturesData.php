<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppEdgeFeaturesData
{
    public function __construct(
        public bool $access,
        public bool $available,
        public bool $error_pages,
        public bool $firewall,
        public bool $traffic_logs,
        public ?string $unavailable_reason,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            access: (bool) $data['access'],
            available: (bool) $data['available'],
            error_pages: (bool) $data['error_pages'],
            firewall: (bool) $data['firewall'],
            traffic_logs: (bool) $data['traffic_logs'],
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['access'] = $this->access;
        $data['available'] = $this->available;
        $data['error_pages'] = $this->error_pages;
        $data['firewall'] = $this->firewall;
        $data['traffic_logs'] = $this->traffic_logs;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;

        return $data;
    }
}
