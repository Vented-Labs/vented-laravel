<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AccessData
{
    /**
     * @param  list<AccessTargetData>  $targets
     */
    public function __construct(
        public ?string $codes_refused_at,
        public ?StatusData $delivery,
        public string $id,
        public array $targets,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            codes_refused_at: $data['codes_refused_at'] === null ? null : (string) $data['codes_refused_at'],
            delivery: $data['delivery'] === null ? null : StatusData::fromArray(self::objectValue($data['delivery'])),
            id: (string) $data['id'],
            targets: array_map(static fn (mixed $value): AccessTargetData => AccessTargetData::fromArray(self::objectValue($value)), self::listValue($data['targets'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['codes_refused_at'] = $this->codes_refused_at === null ? null : $this->codes_refused_at;
        $data['delivery'] = $this->delivery === null ? null : $this->delivery->toArray();
        $data['id'] = $this->id;
        $data['targets'] = array_map(static fn (AccessTargetData $value) => $value->toArray(), $this->targets);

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
