<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppStorageMetaFormOptions
{
    /**
     * @param  list<AppMountSlotData>  $slots
     * @param  list<AppStorageVolumeOption>  $volumes
     */
    public function __construct(
        public int $minimum_volumes,
        public bool $requirements_available,
        public array $slots,
        public array $volumes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            minimum_volumes: (int) $data['minimum_volumes'],
            requirements_available: (bool) $data['requirements_available'],
            slots: array_map(static fn (mixed $value): AppMountSlotData => AppMountSlotData::fromArray(self::objectValue($value)), self::listValue($data['slots'])),
            volumes: array_map(static fn (mixed $value): AppStorageVolumeOption => AppStorageVolumeOption::fromArray(self::objectValue($value)), self::listValue($data['volumes'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['minimum_volumes'] = $this->minimum_volumes;
        $data['requirements_available'] = $this->requirements_available;
        $data['slots'] = array_map(static fn (AppMountSlotData $value) => $value->toArray(), $this->slots);
        $data['volumes'] = array_map(static fn (AppStorageVolumeOption $value) => $value->toArray(), $this->volumes);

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
