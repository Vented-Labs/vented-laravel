<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppNextCronData
{
    public function __construct(
        public string $name,
        public string $run_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            run_at: (string) $data['run_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name;
        $data['run_at'] = $this->run_at;

        return $data;
    }
}
