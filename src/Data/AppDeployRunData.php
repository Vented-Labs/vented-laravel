<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DeployTriggerType;

final readonly class AppDeployRunData
{
    public function __construct(
        public ?string $completed_at,
        public string $created_at,
        public ?int $duration_seconds,
        public string $id,
        public ?string $message,
        public ?string $ref,
        public bool $serving,
        public ?string $short_sha,
        public ?string $started_at,
        public StatusData $status,
        public string $trigger_label,
        public DeployTriggerType $trigger_type,
        public ?UserRef $triggered_by,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            completed_at: $data['completed_at'] === null ? null : (string) $data['completed_at'],
            created_at: (string) $data['created_at'],
            duration_seconds: $data['duration_seconds'] === null ? null : (int) $data['duration_seconds'],
            id: (string) $data['id'],
            message: $data['message'] === null ? null : (string) $data['message'],
            ref: $data['ref'] === null ? null : (string) $data['ref'],
            serving: (bool) $data['serving'],
            short_sha: $data['short_sha'] === null ? null : (string) $data['short_sha'],
            started_at: $data['started_at'] === null ? null : (string) $data['started_at'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            trigger_label: (string) $data['trigger_label'],
            trigger_type: DeployTriggerType::from((string) $data['trigger_type']),
            triggered_by: $data['triggered_by'] === null ? null : UserRef::fromArray(self::objectValue($data['triggered_by'])),
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['completed_at'] = $this->completed_at === null ? null : $this->completed_at;
        $data['created_at'] = $this->created_at;
        $data['duration_seconds'] = $this->duration_seconds === null ? null : $this->duration_seconds;
        $data['id'] = $this->id;
        $data['message'] = $this->message === null ? null : $this->message;
        $data['ref'] = $this->ref === null ? null : $this->ref;
        $data['serving'] = $this->serving;
        $data['short_sha'] = $this->short_sha === null ? null : $this->short_sha;
        $data['started_at'] = $this->started_at === null ? null : $this->started_at;
        $data['status'] = $this->status->toArray();
        $data['trigger_label'] = $this->trigger_label;
        $data['trigger_type'] = $this->trigger_type->value;
        $data['triggered_by'] = $this->triggered_by === null ? null : $this->triggered_by->toArray();
        $data['url'] = $this->url;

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
