<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitConnectionOption
{
    public function __construct(
        public ?string $authorize_url,
        public string $host,
        public string $icon,
        public string $label,
        public bool $lists_branches,
        public bool $lists_repositories,
        public ?string $manage_url,
        public string $provider,
        public bool $receives_pushes,
        public ?string $repository_url,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            authorize_url: $data['authorize_url'] === null ? null : (string) $data['authorize_url'],
            host: (string) $data['host'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            lists_branches: (bool) $data['lists_branches'],
            lists_repositories: (bool) $data['lists_repositories'],
            manage_url: $data['manage_url'] === null ? null : (string) $data['manage_url'],
            provider: (string) $data['provider'],
            receives_pushes: (bool) $data['receives_pushes'],
            repository_url: $data['repository_url'] === null ? null : (string) $data['repository_url'],
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['authorize_url'] = $this->authorize_url === null ? null : $this->authorize_url;
        $data['host'] = $this->host;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['lists_branches'] = $this->lists_branches;
        $data['lists_repositories'] = $this->lists_repositories;
        $data['manage_url'] = $this->manage_url === null ? null : $this->manage_url;
        $data['provider'] = $this->provider;
        $data['receives_pushes'] = $this->receives_pushes;
        $data['repository_url'] = $this->repository_url === null ? null : $this->repository_url;
        $data['value'] = $this->value;

        return $data;
    }
}
