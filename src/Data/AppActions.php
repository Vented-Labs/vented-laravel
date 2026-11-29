<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppActions
{
    public function __construct(
        public bool $delete,
        public bool $restart,
        public bool $sleep,
        public bool $start,
        public bool $stop,
        public bool $wake,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            delete: (bool) $data['delete'],
            restart: (bool) $data['restart'],
            sleep: (bool) $data['sleep'],
            start: (bool) $data['start'],
            stop: (bool) $data['stop'],
            wake: (bool) $data['wake'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['delete'] = $this->delete;
        $data['restart'] = $this->restart;
        $data['sleep'] = $this->sleep;
        $data['start'] = $this->start;
        $data['stop'] = $this->stop;
        $data['wake'] = $this->wake;

        return $data;
    }
}
