<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BuildData
{
    /**
     * @param  list<RollbackTargetData>  $rollback_targets
     * @param  list<BuildStepData>  $steps
     */
    public function __construct(
        public NamedOption $build_config,
        public bool $can_roll_back,
        public ?string $commit_sha,
        public ?string $completed_at,
        public string $created_at,
        public BuildDeployRef $deploy,
        public ?string $error,
        public ?string $error_message,
        public string $id,
        public bool $is_live,
        public ?string $pruned_at,
        public ?StatusData $queued_reason,
        public ?string $queued_reason_description,
        public ?string $roll_back_reason,
        public ?string $rollback_of,
        public array $rollback_targets,
        public ?string $started_at,
        public StatusData $status,
        public array $steps,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            build_config: NamedOption::fromArray(self::objectValue($data['build_config'])),
            can_roll_back: (bool) $data['can_roll_back'],
            commit_sha: $data['commit_sha'] === null ? null : (string) $data['commit_sha'],
            completed_at: $data['completed_at'] === null ? null : (string) $data['completed_at'],
            created_at: (string) $data['created_at'],
            deploy: BuildDeployRef::fromArray(self::objectValue($data['deploy'])),
            error: $data['error'] === null ? null : (string) $data['error'],
            error_message: $data['error_message'] === null ? null : (string) $data['error_message'],
            id: (string) $data['id'],
            is_live: (bool) $data['is_live'],
            pruned_at: $data['pruned_at'] === null ? null : (string) $data['pruned_at'],
            queued_reason: $data['queued_reason'] === null ? null : StatusData::fromArray(self::objectValue($data['queued_reason'])),
            queued_reason_description: $data['queued_reason_description'] === null ? null : (string) $data['queued_reason_description'],
            roll_back_reason: $data['roll_back_reason'] === null ? null : (string) $data['roll_back_reason'],
            rollback_of: $data['rollback_of'] === null ? null : (string) $data['rollback_of'],
            rollback_targets: array_map(static fn (mixed $value): RollbackTargetData => RollbackTargetData::fromArray(self::objectValue($value)), self::listValue($data['rollback_targets'])),
            started_at: $data['started_at'] === null ? null : (string) $data['started_at'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            steps: array_map(static fn (mixed $value): BuildStepData => BuildStepData::fromArray(self::objectValue($value)), self::listValue($data['steps'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['build_config'] = $this->build_config->toArray();
        $data['can_roll_back'] = $this->can_roll_back;
        $data['commit_sha'] = $this->commit_sha === null ? null : $this->commit_sha;
        $data['completed_at'] = $this->completed_at === null ? null : $this->completed_at;
        $data['created_at'] = $this->created_at;
        $data['deploy'] = $this->deploy->toArray();
        $data['error'] = $this->error === null ? null : $this->error;
        $data['error_message'] = $this->error_message === null ? null : $this->error_message;
        $data['id'] = $this->id;
        $data['is_live'] = $this->is_live;
        $data['pruned_at'] = $this->pruned_at === null ? null : $this->pruned_at;
        $data['queued_reason'] = $this->queued_reason === null ? null : $this->queued_reason->toArray();
        $data['queued_reason_description'] = $this->queued_reason_description === null ? null : $this->queued_reason_description;
        $data['roll_back_reason'] = $this->roll_back_reason === null ? null : $this->roll_back_reason;
        $data['rollback_of'] = $this->rollback_of === null ? null : $this->rollback_of;
        $data['rollback_targets'] = array_map(static fn (RollbackTargetData $value) => $value->toArray(), $this->rollback_targets);
        $data['started_at'] = $this->started_at === null ? null : $this->started_at;
        $data['status'] = $this->status->toArray();
        $data['steps'] = array_map(static fn (BuildStepData $value) => $value->toArray(), $this->steps);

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
