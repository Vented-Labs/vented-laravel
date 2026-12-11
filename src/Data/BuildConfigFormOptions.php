<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BuildConfigFormOptions
{
    /**
     * @param  list<GitConnectProviderOption>  $connect_providers
     * @param  list<DeployTypeOption>  $deploy_types
     * @param  list<GitConnectionOption>  $git_connections
     * @param  list<FormOption>  $groups
     * @param  list<BuildPresetOption>  $presets
     * @param  list<FormOption>  $sites
     * @param  list<BuildStorageOption>  $storages
     */
    public function __construct(
        public array $connect_providers,
        public array $deploy_types,
        public array $git_connections,
        public ?string $git_connections_url,
        public array $groups,
        public array $presets,
        public array $sites,
        public array $storages,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            connect_providers: array_map(static fn (mixed $value): GitConnectProviderOption => GitConnectProviderOption::fromArray(self::objectValue($value)), self::listValue($data['connect_providers'])),
            deploy_types: array_map(static fn (mixed $value): DeployTypeOption => DeployTypeOption::fromArray(self::objectValue($value)), self::listValue($data['deploy_types'])),
            git_connections: array_map(static fn (mixed $value): GitConnectionOption => GitConnectionOption::fromArray(self::objectValue($value)), self::listValue($data['git_connections'])),
            git_connections_url: $data['git_connections_url'] === null ? null : (string) $data['git_connections_url'],
            groups: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['groups'])),
            presets: array_map(static fn (mixed $value): BuildPresetOption => BuildPresetOption::fromArray(self::objectValue($value)), self::listValue($data['presets'])),
            sites: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['sites'])),
            storages: array_map(static fn (mixed $value): BuildStorageOption => BuildStorageOption::fromArray(self::objectValue($value)), self::listValue($data['storages'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['connect_providers'] = array_map(static fn (GitConnectProviderOption $value) => $value->toArray(), $this->connect_providers);
        $data['deploy_types'] = array_map(static fn (DeployTypeOption $value) => $value->toArray(), $this->deploy_types);
        $data['git_connections'] = array_map(static fn (GitConnectionOption $value) => $value->toArray(), $this->git_connections);
        $data['git_connections_url'] = $this->git_connections_url === null ? null : $this->git_connections_url;
        $data['groups'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->groups);
        $data['presets'] = array_map(static fn (BuildPresetOption $value) => $value->toArray(), $this->presets);
        $data['sites'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->sites);
        $data['storages'] = array_map(static fn (BuildStorageOption $value) => $value->toArray(), $this->storages);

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
