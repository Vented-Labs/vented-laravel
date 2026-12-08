<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class VolumeDataData
{
    public function __construct(
        public string $component,
        public string $kind,
        public string $label,
        public string $software,
        public ?string $version,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            component: (string) $data['component'],
            kind: (string) $data['kind'],
            label: (string) $data['label'],
            software: (string) $data['software'],
            version: $data['version'] === null ? null : (string) $data['version'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['component'] = $this->component;
        $data['kind'] = $this->kind;
        $data['label'] = $this->label;
        $data['software'] = $this->software;
        $data['version'] = $this->version === null ? null : $this->version;

        return $data;
    }
}
