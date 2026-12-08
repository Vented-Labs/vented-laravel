<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppMountSlotCondition
{
    public function __construct(
        public bool $boolean,
        public string $field,
        public string $label,
        public string $value_label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            boolean: (bool) $data['boolean'],
            field: (string) $data['field'],
            label: (string) $data['label'],
            value_label: (string) $data['value_label'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['boolean'] = $this->boolean;
        $data['field'] = $this->field;
        $data['label'] = $this->label;
        $data['value_label'] = $this->value_label;

        return $data;
    }
}
