<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\BuildPreset;
use Vented\Enums\DeployType;

final readonly class StoreBuildConfigData
{
    /**
     * @param  list<string>|null  $shared_directories
     * @param  list<string>|null  $shared_paths
     */
    public function __construct(
        public string $branch,
        public ?string $build_command,
        public int $builds_to_keep,
        public ?bool $clean_node_modules,
        public bool $deploy_on_push,
        public ?string $deploy_path,
        public DeployType $deploy_type,
        public ?string $git_connection_id,
        public ?string $git_repository_id,
        public ?string $health_check_path,
        public ?string $install_command,
        public string $name,
        public ?string $post_release_command,
        public ?BuildPreset $preset,
        public ?string $publish_directory,
        public ?string $release_command,
        public ?string $repository,
        public ?string $repository_id,
        public ?string $root_directory,
        public ?array $shared_directories,
        public ?array $shared_paths,
        public ?string $site_id,
        public ?string $storage_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            branch: (string) $data['branch'],
            build_command: $data['build_command'] === null ? null : (string) $data['build_command'],
            builds_to_keep: (int) $data['builds_to_keep'],
            clean_node_modules: $data['clean_node_modules'] === null ? null : (bool) $data['clean_node_modules'],
            deploy_on_push: (bool) $data['deploy_on_push'],
            deploy_path: $data['deploy_path'] === null ? null : (string) $data['deploy_path'],
            deploy_type: DeployType::from((string) $data['deploy_type']),
            git_connection_id: $data['git_connection_id'] === null ? null : (string) $data['git_connection_id'],
            git_repository_id: $data['git_repository_id'] === null ? null : (string) $data['git_repository_id'],
            health_check_path: $data['health_check_path'] === null ? null : (string) $data['health_check_path'],
            install_command: $data['install_command'] === null ? null : (string) $data['install_command'],
            name: (string) $data['name'],
            post_release_command: $data['post_release_command'] === null ? null : (string) $data['post_release_command'],
            preset: $data['preset'] === null ? null : BuildPreset::from((string) $data['preset']),
            publish_directory: $data['publish_directory'] === null ? null : (string) $data['publish_directory'],
            release_command: $data['release_command'] === null ? null : (string) $data['release_command'],
            repository: $data['repository'] === null ? null : (string) $data['repository'],
            repository_id: $data['repository_id'] === null ? null : (string) $data['repository_id'],
            root_directory: $data['root_directory'] === null ? null : (string) $data['root_directory'],
            shared_directories: $data['shared_directories'] === null ? null : array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_directories'])),
            shared_paths: $data['shared_paths'] === null ? null : array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_paths'])),
            site_id: $data['site_id'] === null ? null : (string) $data['site_id'],
            storage_id: $data['storage_id'] === null ? null : (string) $data['storage_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['branch'] = $this->branch;
        $data['build_command'] = $this->build_command === null ? null : $this->build_command;
        $data['builds_to_keep'] = $this->builds_to_keep;
        $data['clean_node_modules'] = $this->clean_node_modules === null ? null : $this->clean_node_modules;
        $data['deploy_on_push'] = $this->deploy_on_push;
        $data['deploy_path'] = $this->deploy_path === null ? null : $this->deploy_path;
        $data['deploy_type'] = $this->deploy_type->value;
        $data['git_connection_id'] = $this->git_connection_id === null ? null : $this->git_connection_id;
        $data['git_repository_id'] = $this->git_repository_id === null ? null : $this->git_repository_id;
        $data['health_check_path'] = $this->health_check_path === null ? null : $this->health_check_path;
        $data['install_command'] = $this->install_command === null ? null : $this->install_command;
        $data['name'] = $this->name;
        $data['post_release_command'] = $this->post_release_command === null ? null : $this->post_release_command;
        $data['preset'] = $this->preset === null ? null : $this->preset->value;
        $data['publish_directory'] = $this->publish_directory === null ? null : $this->publish_directory;
        $data['release_command'] = $this->release_command === null ? null : $this->release_command;
        $data['repository'] = $this->repository === null ? null : $this->repository;
        $data['repository_id'] = $this->repository_id === null ? null : $this->repository_id;
        $data['root_directory'] = $this->root_directory === null ? null : $this->root_directory;
        $data['shared_directories'] = $this->shared_directories === null ? null : $this->shared_directories;
        $data['shared_paths'] = $this->shared_paths === null ? null : $this->shared_paths;
        $data['site_id'] = $this->site_id === null ? null : $this->site_id;
        $data['storage_id'] = $this->storage_id === null ? null : $this->storage_id;

        return $data;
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
