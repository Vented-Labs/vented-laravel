<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ServiceOutputData
{
    public function __construct(
        public string $name,
        public bool $sensitive,
        public ?string $value,
        public ?string $variable,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            sensitive: (bool) $data['sensitive'],
            value: $data['value'] === null ? null : (string) $data['value'],
            variable: $data['variable'] === null ? null : (string) $data['variable'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name;
        $data['sensitive'] = $this->sensitive;
        $data['value'] = $this->value === null ? null : $this->value;
        $data['variable'] = $this->variable === null ? null : $this->variable;

        return $data;
    }
}
