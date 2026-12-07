<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitSyncData
{
    /**
     * @param  list<string>  $conflict_paths
     * @param  array<string, mixed>  $environment
     * @param  list<string>  $review_files
     * @param  list<GitSyncWarningData>  $warnings
     */
    public function __construct(
        public int $ahead,
        public string $branch,
        public array $conflict_paths,
        public bool $enabled,
        public array $environment,
        public ?string $head_sha,
        public string $id,
        public ?string $last_error_code,
        public ?string $last_pushed_at,
        public ?string $profile,
        public ?string $review_commit,
        public array $review_files,
        public ?StatusData $status,
        public ?string $upstream_sha,
        public array $warnings,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            ahead: (int) $data['ahead'],
            branch: (string) $data['branch'],
            conflict_paths: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['conflict_paths'])),
            enabled: (bool) $data['enabled'],
            environment: self::objectValue($data['environment']),
            head_sha: $data['head_sha'] === null ? null : (string) $data['head_sha'],
            id: (string) $data['id'],
            last_error_code: $data['last_error_code'] === null ? null : (string) $data['last_error_code'],
            last_pushed_at: $data['last_pushed_at'] === null ? null : (string) $data['last_pushed_at'],
            profile: $data['profile'] === null ? null : (string) $data['profile'],
            review_commit: $data['review_commit'] === null ? null : (string) $data['review_commit'],
            review_files: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['review_files'])),
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
            upstream_sha: $data['upstream_sha'] === null ? null : (string) $data['upstream_sha'],
            warnings: array_map(static fn (mixed $value): GitSyncWarningData => GitSyncWarningData::fromArray(self::objectValue($value)), self::listValue($data['warnings'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['ahead'] = $this->ahead;
        $data['branch'] = $this->branch;
        $data['conflict_paths'] = $this->conflict_paths;
        $data['enabled'] = $this->enabled;
        $data['environment'] = $this->environment;
        $data['head_sha'] = $this->head_sha === null ? null : $this->head_sha;
        $data['id'] = $this->id;
        $data['last_error_code'] = $this->last_error_code === null ? null : $this->last_error_code;
        $data['last_pushed_at'] = $this->last_pushed_at === null ? null : $this->last_pushed_at;
        $data['profile'] = $this->profile === null ? null : $this->profile;
        $data['review_commit'] = $this->review_commit === null ? null : $this->review_commit;
        $data['review_files'] = $this->review_files;
        $data['status'] = $this->status === null ? null : $this->status->toArray();
        $data['upstream_sha'] = $this->upstream_sha === null ? null : $this->upstream_sha;
        $data['warnings'] = array_map(static fn (GitSyncWarningData $value) => $value->toArray(), $this->warnings);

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
