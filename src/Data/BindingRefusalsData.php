<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BindingRefusalsData
{
    public function __construct(
        public int $count,
        public string $first_at,
        public string $last_at,
        public bool $since_rotation,
        public int $window_days,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) $data['count'],
            first_at: (string) $data['first_at'],
            last_at: (string) $data['last_at'],
            since_rotation: (bool) $data['since_rotation'],
            window_days: (int) $data['window_days'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['count'] = $this->count;
        $data['first_at'] = $this->first_at;
        $data['last_at'] = $this->last_at;
        $data['since_rotation'] = $this->since_rotation;
        $data['window_days'] = $this->window_days;

        return $data;
    }
}
