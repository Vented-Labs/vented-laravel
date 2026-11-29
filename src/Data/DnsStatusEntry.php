<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsStatusEntry
{
    public function __construct(
        public string $name,
        public ?StatusData $record_status,
        public ?bool $status,
        public string $type,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            record_status: $data['record_status'] === null ? null : StatusData::fromArray(self::objectValue($data['record_status'])),
            status: $data['status'] === null ? null : (bool) $data['status'],
            type: (string) $data['type'],
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name;
        $data['record_status'] = $this->record_status === null ? null : $this->record_status->toArray();
        $data['status'] = $this->status === null ? null : $this->status;
        $data['type'] = $this->type;
        $data['value'] = $this->value;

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
