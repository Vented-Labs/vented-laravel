<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppStorageSlotsData
{
    /**
     * @param  list<AppMountSlotData>  $slots
     */
    public function __construct(
        public string $id,
        public array $slots,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            slots: array_map(static fn (mixed $value): AppMountSlotData => AppMountSlotData::fromArray(self::objectValue($value)), self::listValue($data['slots'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['slots'] = array_map(static fn (AppMountSlotData $value) => $value->toArray(), $this->slots);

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
