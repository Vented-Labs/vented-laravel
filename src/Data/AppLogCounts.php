<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppLogCounts
{
    public function __construct(
        public int $all,
        public int $app,
        public int $setup,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            all: (int) $data['all'],
            app: (int) $data['app'],
            setup: (int) $data['setup'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['all'] = $this->all;
        $data['app'] = $this->app;
        $data['setup'] = $this->setup;

        return $data;
    }
}
