<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppStorageVolumeOption
{
    /**
     * @param  list<BlockStorageUseData>  $uses
     */
    public function __construct(
        public ?VolumeDataData $holds,
        public string $id,
        public string $name,
        public ?int $size_gb,
        public StatusData $status,
        public StorageClassRef $storage_class,
        public ?float $used_gb,
        public array $uses,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            holds: $data['holds'] === null ? null : VolumeDataData::fromArray(self::objectValue($data['holds'])),
            id: (string) $data['id'],
            name: (string) $data['name'],
            size_gb: $data['size_gb'] === null ? null : (int) $data['size_gb'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            storage_class: StorageClassRef::fromArray(self::objectValue($data['storage_class'])),
            used_gb: $data['used_gb'] === null ? null : (float) $data['used_gb'],
            uses: array_map(static fn (mixed $value): BlockStorageUseData => BlockStorageUseData::fromArray(self::objectValue($value)), self::listValue($data['uses'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['holds'] = $this->holds === null ? null : $this->holds->toArray();
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['size_gb'] = $this->size_gb === null ? null : $this->size_gb;
        $data['status'] = $this->status->toArray();
        $data['storage_class'] = $this->storage_class->toArray();
        $data['used_gb'] = $this->used_gb === null ? null : $this->used_gb;
        $data['uses'] = array_map(static fn (BlockStorageUseData $value) => $value->toArray(), $this->uses);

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

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
