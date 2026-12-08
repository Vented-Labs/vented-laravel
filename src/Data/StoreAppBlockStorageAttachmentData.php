<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StoreAppBlockStorageAttachmentData
{
    public function __construct(
        public ?string $block_storage_id,
        public string $mount_point,
        public ?StoreAppNewVolumeData $new_volume,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            block_storage_id: $data['block_storage_id'] === null ? null : (string) $data['block_storage_id'],
            mount_point: (string) $data['mount_point'],
            new_volume: $data['new_volume'] === null ? null : StoreAppNewVolumeData::fromArray(self::objectValue($data['new_volume'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['block_storage_id'] = $this->block_storage_id === null ? null : $this->block_storage_id;
        $data['mount_point'] = $this->mount_point;
        $data['new_volume'] = $this->new_volume === null ? null : $this->new_volume->toArray();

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
