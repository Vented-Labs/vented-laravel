<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BlockStorageUseData
{
    public function __construct(
        public string $app_id,
        public string $app_name,
        public bool $data,
        public string $mount_point,
        public ?string $slot_label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_id: (string) $data['app_id'],
            app_name: (string) $data['app_name'],
            data: (bool) $data['data'],
            mount_point: (string) $data['mount_point'],
            slot_label: $data['slot_label'] === null ? null : (string) $data['slot_label'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_id'] = $this->app_id;
        $data['app_name'] = $this->app_name;
        $data['data'] = $this->data;
        $data['mount_point'] = $this->mount_point;
        $data['slot_label'] = $this->slot_label === null ? null : $this->slot_label;

        return $data;
    }
}
