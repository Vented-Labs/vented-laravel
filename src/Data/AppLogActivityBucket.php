<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppLogActivityBucket
{
    public function __construct(
        public int $lines,
        public string $start,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            lines: (int) $data['lines'],
            start: (string) $data['start'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['lines'] = $this->lines;
        $data['start'] = $this->start;

        return $data;
    }
}
