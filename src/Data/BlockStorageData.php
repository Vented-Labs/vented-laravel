<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BlockStorageData
{
    /**
     * @param  list<BlockStorageUseData>  $uses
     */
    public function __construct(
        public ?string $created_at,
        public ?BlockStorageEraseState $erase,
        public ?string $filesystem,
        public ?VolumeDataData $holds,
        public string $id,
        public string $name,
        public ?int $size_gb,
        public StatusData $status,
        public ?string $status_error,
        public StorageClassRef $storage_class,
        public ?float $usage,
        public ?int $used_space_mb,
        public array $uses,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            created_at: $data['created_at'] === null ? null : (string) $data['created_at'],
            erase: $data['erase'] === null ? null : BlockStorageEraseState::fromArray(self::objectValue($data['erase'])),
            filesystem: $data['filesystem'] === null ? null : (string) $data['filesystem'],
            holds: $data['holds'] === null ? null : VolumeDataData::fromArray(self::objectValue($data['holds'])),
            id: (string) $data['id'],
            name: (string) $data['name'],
            size_gb: $data['size_gb'] === null ? null : (int) $data['size_gb'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            status_error: $data['status_error'] === null ? null : (string) $data['status_error'],
            storage_class: StorageClassRef::fromArray(self::objectValue($data['storage_class'])),
            usage: $data['usage'] === null ? null : (float) $data['usage'],
            used_space_mb: $data['used_space_mb'] === null ? null : (int) $data['used_space_mb'],
            uses: array_map(static fn (mixed $value): BlockStorageUseData => BlockStorageUseData::fromArray(self::objectValue($value)), self::listValue($data['uses'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['created_at'] = $this->created_at === null ? null : $this->created_at;
        $data['erase'] = $this->erase === null ? null : $this->erase->toArray();
        $data['filesystem'] = $this->filesystem === null ? null : $this->filesystem;
        $data['holds'] = $this->holds === null ? null : $this->holds->toArray();
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['size_gb'] = $this->size_gb === null ? null : $this->size_gb;
        $data['status'] = $this->status->toArray();
        $data['status_error'] = $this->status_error === null ? null : $this->status_error;
        $data['storage_class'] = $this->storage_class->toArray();
        $data['usage'] = $this->usage === null ? null : $this->usage;
        $data['used_space_mb'] = $this->used_space_mb === null ? null : $this->used_space_mb;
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
