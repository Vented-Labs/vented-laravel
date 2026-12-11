<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class EnvironmentMoveData
{
    public function __construct(
        public ?int $actual_hold_ms,
        public bool $can_cancel,
        public ?string $completed_at,
        public string $environment_id,
        public ?int $estimated_cutover_seconds,
        public ?string $failure_reason,
        public string $id,
        public string $platform_move_id,
        public int $progress_percent,
        public string $source_location_id,
        public ?string $source_location_name,
        public ?string $started_at,
        public StatusData $status,
        public string $target_location_id,
        public ?string $target_location_name,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            actual_hold_ms: $data['actual_hold_ms'] === null ? null : (int) $data['actual_hold_ms'],
            can_cancel: (bool) $data['can_cancel'],
            completed_at: $data['completed_at'] === null ? null : (string) $data['completed_at'],
            environment_id: (string) $data['environment_id'],
            estimated_cutover_seconds: $data['estimated_cutover_seconds'] === null ? null : (int) $data['estimated_cutover_seconds'],
            failure_reason: $data['failure_reason'] === null ? null : (string) $data['failure_reason'],
            id: (string) $data['id'],
            platform_move_id: (string) $data['platform_move_id'],
            progress_percent: (int) $data['progress_percent'],
            source_location_id: (string) $data['source_location_id'],
            source_location_name: $data['source_location_name'] === null ? null : (string) $data['source_location_name'],
            started_at: $data['started_at'] === null ? null : (string) $data['started_at'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            target_location_id: (string) $data['target_location_id'],
            target_location_name: $data['target_location_name'] === null ? null : (string) $data['target_location_name'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['actual_hold_ms'] = $this->actual_hold_ms === null ? null : $this->actual_hold_ms;
        $data['can_cancel'] = $this->can_cancel;
        $data['completed_at'] = $this->completed_at === null ? null : $this->completed_at;
        $data['environment_id'] = $this->environment_id;
        $data['estimated_cutover_seconds'] = $this->estimated_cutover_seconds === null ? null : $this->estimated_cutover_seconds;
        $data['failure_reason'] = $this->failure_reason === null ? null : $this->failure_reason;
        $data['id'] = $this->id;
        $data['platform_move_id'] = $this->platform_move_id;
        $data['progress_percent'] = $this->progress_percent;
        $data['source_location_id'] = $this->source_location_id;
        $data['source_location_name'] = $this->source_location_name === null ? null : $this->source_location_name;
        $data['started_at'] = $this->started_at === null ? null : $this->started_at;
        $data['status'] = $this->status->toArray();
        $data['target_location_id'] = $this->target_location_id;
        $data['target_location_name'] = $this->target_location_name === null ? null : $this->target_location_name;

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
