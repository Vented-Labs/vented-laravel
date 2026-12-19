<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ProcessInstanceData
{
    public function __construct(
        public string $group,
        public int $instance,
        public ?int $last_exit,
        public int $restarts,
        public ?string $retry_at,
        public bool $running,
        public ?string $started_at,
        public StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            group: (string) $data['group'],
            instance: (int) $data['instance'],
            last_exit: $data['last_exit'] === null ? null : (int) $data['last_exit'],
            restarts: (int) $data['restarts'],
            retry_at: $data['retry_at'] === null ? null : (string) $data['retry_at'],
            running: (bool) $data['running'],
            started_at: $data['started_at'] === null ? null : (string) $data['started_at'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['group'] = $this->group;
        $data['instance'] = $this->instance;
        $data['last_exit'] = $this->last_exit === null ? null : $this->last_exit;
        $data['restarts'] = $this->restarts;
        $data['retry_at'] = $this->retry_at === null ? null : $this->retry_at;
        $data['running'] = $this->running;
        $data['started_at'] = $this->started_at === null ? null : $this->started_at;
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
