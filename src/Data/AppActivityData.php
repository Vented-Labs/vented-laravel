<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppActivityData
{
    public function __construct(
        public string $id,
        public string $kind,
        public string $occurred_at,
        public ?StatusData $severity,
        public string $title,
        public string $type,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            kind: (string) $data['kind'],
            occurred_at: (string) $data['occurred_at'],
            severity: $data['severity'] === null ? null : StatusData::fromArray(self::objectValue($data['severity'])),
            title: (string) $data['title'],
            type: (string) $data['type'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['kind'] = $this->kind;
        $data['occurred_at'] = $this->occurred_at;
        $data['severity'] = $this->severity === null ? null : $this->severity->toArray();
        $data['title'] = $this->title;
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
