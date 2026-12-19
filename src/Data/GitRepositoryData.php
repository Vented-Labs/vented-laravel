<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\GitProvider;

final readonly class GitRepositoryData
{
    /**
     * @param  list<GitRepositoryBuildData>  $builds
     */
    public function __construct(
        public array $builds,
        public ?string $default_branch,
        public string $full_name,
        public ?string $git_connection_id,
        public string $icon,
        public string $id,
        public bool $private,
        public GitProvider $provider,
        public StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            builds: array_map(static fn (mixed $value): GitRepositoryBuildData => GitRepositoryBuildData::fromArray(self::objectValue($value)), self::listValue($data['builds'])),
            default_branch: $data['default_branch'] === null ? null : (string) $data['default_branch'],
            full_name: (string) $data['full_name'],
            git_connection_id: $data['git_connection_id'] === null ? null : (string) $data['git_connection_id'],
            icon: (string) $data['icon'],
            id: (string) $data['id'],
            private: (bool) $data['private'],
            provider: GitProvider::from((string) $data['provider']),
            status: StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['builds'] = array_map(static fn (GitRepositoryBuildData $value) => $value->toArray(), $this->builds);
        $data['default_branch'] = $this->default_branch === null ? null : $this->default_branch;
        $data['full_name'] = $this->full_name;
        $data['git_connection_id'] = $this->git_connection_id === null ? null : $this->git_connection_id;
        $data['icon'] = $this->icon;
        $data['id'] = $this->id;
        $data['private'] = $this->private;
        $data['provider'] = $this->provider->value;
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
