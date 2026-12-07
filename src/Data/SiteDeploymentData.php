<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class SiteDeploymentData
{
    public function __construct(
        public bool $active,
        public ?string $build_id,
        public ?int $bytes,
        public ?string $commit_sha,
        public ?string $created_at,
        public ?int $files,
        public string $id,
        public ?int $new_bytes,
        public string $short_id,
        public ?string $source,
        public ?string $source_label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            active: (bool) $data['active'],
            build_id: $data['build_id'] === null ? null : (string) $data['build_id'],
            bytes: $data['bytes'] === null ? null : (int) $data['bytes'],
            commit_sha: $data['commit_sha'] === null ? null : (string) $data['commit_sha'],
            created_at: $data['created_at'] === null ? null : (string) $data['created_at'],
            files: $data['files'] === null ? null : (int) $data['files'],
            id: (string) $data['id'],
            new_bytes: $data['new_bytes'] === null ? null : (int) $data['new_bytes'],
            short_id: (string) $data['short_id'],
            source: $data['source'] === null ? null : (string) $data['source'],
            source_label: $data['source_label'] === null ? null : (string) $data['source_label'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['active'] = $this->active;
        $data['build_id'] = $this->build_id === null ? null : $this->build_id;
        $data['bytes'] = $this->bytes === null ? null : $this->bytes;
        $data['commit_sha'] = $this->commit_sha === null ? null : $this->commit_sha;
        $data['created_at'] = $this->created_at === null ? null : $this->created_at;
        $data['files'] = $this->files === null ? null : $this->files;
        $data['id'] = $this->id;
        $data['new_bytes'] = $this->new_bytes === null ? null : $this->new_bytes;
        $data['short_id'] = $this->short_id;
        $data['source'] = $this->source === null ? null : $this->source;
        $data['source_label'] = $this->source_label === null ? null : $this->source_label;

        return $data;
    }
}
