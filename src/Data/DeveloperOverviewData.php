<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DeveloperOverviewData
{
    public function __construct(
        public int $cron_job_count,
        public string $environment_id,
        public int $git_connection_count,
        public ?StatusData $git_status,
        public string $project_id,
        public int $ssh_key_count,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            cron_job_count: (int) $data['cron_job_count'],
            environment_id: (string) $data['environment_id'],
            git_connection_count: (int) $data['git_connection_count'],
            git_status: $data['git_status'] === null ? null : StatusData::fromArray(self::objectValue($data['git_status'])),
            project_id: (string) $data['project_id'],
            ssh_key_count: (int) $data['ssh_key_count'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['cron_job_count'] = $this->cron_job_count;
        $data['environment_id'] = $this->environment_id;
        $data['git_connection_count'] = $this->git_connection_count;
        $data['git_status'] = $this->git_status === null ? null : $this->git_status->toArray();
        $data['project_id'] = $this->project_id;
        $data['ssh_key_count'] = $this->ssh_key_count;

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
