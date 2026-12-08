<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppMountSlotData
{
    public function __construct(
        public bool $application,
        public ?AppMountSlotCondition $condition,
        public ?string $data,
        public ?string $data_label,
        public string $hint,
        public string $label,
        public string $path,
        public bool $required,
        public string $slot,
        public int $suggested_gb,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            application: (bool) $data['application'],
            condition: $data['condition'] === null ? null : AppMountSlotCondition::fromArray(self::objectValue($data['condition'])),
            data: $data['data'] === null ? null : (string) $data['data'],
            data_label: $data['data_label'] === null ? null : (string) $data['data_label'],
            hint: (string) $data['hint'],
            label: (string) $data['label'],
            path: (string) $data['path'],
            required: (bool) $data['required'],
            slot: (string) $data['slot'],
            suggested_gb: (int) $data['suggested_gb'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['application'] = $this->application;
        $data['condition'] = $this->condition === null ? null : $this->condition->toArray();
        $data['data'] = $this->data === null ? null : $this->data;
        $data['data_label'] = $this->data_label === null ? null : $this->data_label;
        $data['hint'] = $this->hint;
        $data['label'] = $this->label;
        $data['path'] = $this->path;
        $data['required'] = $this->required;
        $data['slot'] = $this->slot;
        $data['suggested_gb'] = $this->suggested_gb;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function objectValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an object value.');
        }

        /** @var array<string, mixed> $value */
        return $value;
    }
}
