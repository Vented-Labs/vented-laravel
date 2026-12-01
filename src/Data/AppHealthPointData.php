<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppHealthPointData
{
    public function __construct(
        public ?StatusData $health,
        public string $sampled_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            health: $data['health'] === null ? null : StatusData::fromArray(self::objectValue($data['health'])),
            sampled_at: (string) $data['sampled_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['health'] = $this->health === null ? null : $this->health->toArray();
        $data['sampled_at'] = $this->sampled_at;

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
