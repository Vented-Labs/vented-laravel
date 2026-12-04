<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitConnectionsMeta
{
    /**
     * @param  list<FormOption>  $projects
     * @param  list<GitConnectProviderOption>  $providers
     */
    public function __construct(
        public ?string $bitbucket_connect_url,
        public bool $can_manage,
        public ?string $git_server_url,
        public ?string $github_connect_url,
        public ?string $gitlab_connect_url,
        public ?string $gitlab_self_managed_url,
        public string $organization_id,
        public string $organization_name,
        public array $projects,
        public array $providers,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bitbucket_connect_url: $data['bitbucket_connect_url'] === null ? null : (string) $data['bitbucket_connect_url'],
            can_manage: (bool) $data['can_manage'],
            git_server_url: $data['git_server_url'] === null ? null : (string) $data['git_server_url'],
            github_connect_url: $data['github_connect_url'] === null ? null : (string) $data['github_connect_url'],
            gitlab_connect_url: $data['gitlab_connect_url'] === null ? null : (string) $data['gitlab_connect_url'],
            gitlab_self_managed_url: $data['gitlab_self_managed_url'] === null ? null : (string) $data['gitlab_self_managed_url'],
            organization_id: (string) $data['organization_id'],
            organization_name: (string) $data['organization_name'],
            projects: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['projects'])),
            providers: array_map(static fn (mixed $value): GitConnectProviderOption => GitConnectProviderOption::fromArray(self::objectValue($value)), self::listValue($data['providers'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['bitbucket_connect_url'] = $this->bitbucket_connect_url === null ? null : $this->bitbucket_connect_url;
        $data['can_manage'] = $this->can_manage;
        $data['git_server_url'] = $this->git_server_url === null ? null : $this->git_server_url;
        $data['github_connect_url'] = $this->github_connect_url === null ? null : $this->github_connect_url;
        $data['gitlab_connect_url'] = $this->gitlab_connect_url === null ? null : $this->gitlab_connect_url;
        $data['gitlab_self_managed_url'] = $this->gitlab_self_managed_url === null ? null : $this->gitlab_self_managed_url;
        $data['organization_id'] = $this->organization_id;
        $data['organization_name'] = $this->organization_name;
        $data['projects'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->projects);
        $data['providers'] = array_map(static fn (GitConnectProviderOption $value) => $value->toArray(), $this->providers);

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
