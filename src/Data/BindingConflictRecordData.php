<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BindingConflictRecordData
{
    public function __construct(
        public ?string $id,
        public string $name,
        public string $type,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] === null ? null : (string) $data['id'],
            name: (string) $data['name'],
            type: (string) $data['type'],
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id === null ? null : $this->id;
        $data['name'] = $this->name;
        $data['type'] = $this->type;
        $data['value'] = $this->value;

        return $data;
    }
}
