<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ActivityIndexMeta
{
    public function __construct(
        public bool $available,
        public int $window_hours,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            available: (bool) $data['available'],
            window_hours: (int) $data['window_hours'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['available'] = $this->available;
        $data['window_hours'] = $this->window_hours;

        return $data;
    }
}
