<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ServiceRecordsData
{
    public function __construct(
        public int $applied,
        public bool $propagated,
        public StatusData $status,
        public int $waiting,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            applied: (int) $data['applied'],
            propagated: (bool) $data['propagated'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            waiting: (int) $data['waiting'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['applied'] = $this->applied;
        $data['propagated'] = $this->propagated;
        $data['status'] = $this->status->toArray();
        $data['waiting'] = $this->waiting;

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
