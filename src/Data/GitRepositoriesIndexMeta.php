<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitRepositoriesIndexMeta
{
    /**
     * @param  list<GitConnectionOption>  $git_connections
     */
    public function __construct(
        public string $build_configs_url,
        public bool $can_link,
        public array $git_connections,
        public string $git_connections_url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            build_configs_url: (string) $data['build_configs_url'],
            can_link: (bool) $data['can_link'],
            git_connections: array_map(static fn (mixed $value): GitConnectionOption => GitConnectionOption::fromArray(self::objectValue($value)), self::listValue($data['git_connections'])),
            git_connections_url: (string) $data['git_connections_url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['build_configs_url'] = $this->build_configs_url;
        $data['can_link'] = $this->can_link;
        $data['git_connections'] = array_map(static fn (GitConnectionOption $value) => $value->toArray(), $this->git_connections);
        $data['git_connections_url'] = $this->git_connections_url;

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
