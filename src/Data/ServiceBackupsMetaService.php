<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ServiceBackupsMetaService
{
    public function __construct(
        public ?string $id,
        public string $name,
        public bool $setting_up,
        public ?StatusData $status,
        public string $type,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] === null ? null : (string) $data['id'],
            name: (string) $data['name'],
            setting_up: (bool) $data['setting_up'],
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
            type: (string) $data['type'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id === null ? null : $this->id;
        $data['name'] = $this->name;
        $data['setting_up'] = $this->setting_up;
        $data['status'] = $this->status === null ? null : $this->status->toArray();
        $data['type'] = $this->type;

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
