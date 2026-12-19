<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ActionRunData
{
    /**
     * @param  array<string, mixed>|null  $result
     */
    public function __construct(
        public string $builtin,
        public bool $can_cancel,
        public int $generation,
        public string $id,
        public ?array $result,
        public StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            builtin: (string) $data['builtin'],
            can_cancel: (bool) $data['can_cancel'],
            generation: (int) $data['generation'],
            id: (string) $data['id'],
            result: $data['result'] === null ? null : self::objectValue($data['result']),
            status: StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['builtin'] = $this->builtin;
        $data['can_cancel'] = $this->can_cancel;
        $data['generation'] = $this->generation;
        $data['id'] = $this->id;
        $data['result'] = $this->result === null ? null : $this->result;
        $data['status'] = $this->status->toArray();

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
