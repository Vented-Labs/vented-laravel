<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ActionOfferData
{
    public function __construct(
        public string $id,
        public string $label,
        public bool $mutating,
        public ?string $process_group,
        public string $publisher,
        public string $revision,
        public ?string $software,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            label: (string) $data['label'],
            mutating: (bool) $data['mutating'],
            process_group: $data['process_group'] === null ? null : (string) $data['process_group'],
            publisher: (string) $data['publisher'],
            revision: (string) $data['revision'],
            software: $data['software'] === null ? null : (string) $data['software'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['label'] = $this->label;
        $data['mutating'] = $this->mutating;
        $data['process_group'] = $this->process_group === null ? null : $this->process_group;
        $data['publisher'] = $this->publisher;
        $data['revision'] = $this->revision;
        $data['software'] = $this->software === null ? null : $this->software;

        return $data;
    }
}
