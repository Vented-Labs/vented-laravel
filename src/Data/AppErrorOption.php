<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppErrorOption
{
    public function __construct(
        public string $label,
        public int $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            label: (string) $data['label'],
            status: (int) $data['status'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['label'] = $this->label;
        $data['status'] = $this->status;

        return $data;
    }
}
