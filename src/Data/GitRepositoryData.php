<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\GitProvider;

final readonly class GitRepositoryData
{
    public function __construct(
        public ?string $default_branch,
        public string $full_name,
        public ?string $git_connection_id,
        public string $icon,
        public string $id,
        public bool $private,
        public GitProvider $provider,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            default_branch: $data['default_branch'] === null ? null : (string) $data['default_branch'],
            full_name: (string) $data['full_name'],
            git_connection_id: $data['git_connection_id'] === null ? null : (string) $data['git_connection_id'],
            icon: (string) $data['icon'],
            id: (string) $data['id'],
            private: (bool) $data['private'],
            provider: GitProvider::from((string) $data['provider']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['default_branch'] = $this->default_branch === null ? null : $this->default_branch;
        $data['full_name'] = $this->full_name;
        $data['git_connection_id'] = $this->git_connection_id === null ? null : $this->git_connection_id;
        $data['icon'] = $this->icon;
        $data['id'] = $this->id;
        $data['private'] = $this->private;
        $data['provider'] = $this->provider->value;

        return $data;
    }
}
