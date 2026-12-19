<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DeployType;
use Vented\OptionalValue;

final readonly class UpdateBuildConfigData
{
    /**
     * @param  list<string>|null|OptionalValue  $shared_directories
     * @param  list<string>|null|OptionalValue  $shared_paths
     */
    public function __construct(
        public string|OptionalValue $branch = OptionalValue::Missing,
        public string|null|OptionalValue $build_command = OptionalValue::Missing,
        public string|null|OptionalValue $build_group_id = OptionalValue::Missing,
        public int|OptionalValue $builds_to_keep = OptionalValue::Missing,
        public bool|OptionalValue $clean_node_modules = OptionalValue::Missing,
        public string|null|OptionalValue $deploy_path = OptionalValue::Missing,
        public DeployType|OptionalValue $deploy_type = OptionalValue::Missing,
        public string|null|OptionalValue $git_connection_id = OptionalValue::Missing,
        public string|null|OptionalValue $git_repository_id = OptionalValue::Missing,
        public string|null|OptionalValue $health_check_path = OptionalValue::Missing,
        public string|null|OptionalValue $install_command = OptionalValue::Missing,
        public string|OptionalValue $name = OptionalValue::Missing,
        public string|null|OptionalValue $post_release_command = OptionalValue::Missing,
        public string|null|OptionalValue $publish_directory = OptionalValue::Missing,
        public string|null|OptionalValue $release_command = OptionalValue::Missing,
        public string|null|OptionalValue $repository = OptionalValue::Missing,
        public string|null|OptionalValue $repository_id = OptionalValue::Missing,
        public string|null|OptionalValue $root_directory = OptionalValue::Missing,
        public array|null|OptionalValue $shared_directories = OptionalValue::Missing,
        public array|null|OptionalValue $shared_paths = OptionalValue::Missing,
        public string|null|OptionalValue $site_id = OptionalValue::Missing,
        public string|null|OptionalValue $storage_id = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            branch: array_key_exists('branch', $data) ? (string) $data['branch'] : OptionalValue::Missing,
            build_command: array_key_exists('build_command', $data) ? $data['build_command'] === null ? null : (string) $data['build_command'] : OptionalValue::Missing,
            build_group_id: array_key_exists('build_group_id', $data) ? $data['build_group_id'] === null ? null : (string) $data['build_group_id'] : OptionalValue::Missing,
            builds_to_keep: array_key_exists('builds_to_keep', $data) ? (int) $data['builds_to_keep'] : OptionalValue::Missing,
            clean_node_modules: array_key_exists('clean_node_modules', $data) ? (bool) $data['clean_node_modules'] : OptionalValue::Missing,
            deploy_path: array_key_exists('deploy_path', $data) ? $data['deploy_path'] === null ? null : (string) $data['deploy_path'] : OptionalValue::Missing,
            deploy_type: array_key_exists('deploy_type', $data) ? DeployType::from((string) $data['deploy_type']) : OptionalValue::Missing,
            git_connection_id: array_key_exists('git_connection_id', $data) ? $data['git_connection_id'] === null ? null : (string) $data['git_connection_id'] : OptionalValue::Missing,
            git_repository_id: array_key_exists('git_repository_id', $data) ? $data['git_repository_id'] === null ? null : (string) $data['git_repository_id'] : OptionalValue::Missing,
            health_check_path: array_key_exists('health_check_path', $data) ? $data['health_check_path'] === null ? null : (string) $data['health_check_path'] : OptionalValue::Missing,
            install_command: array_key_exists('install_command', $data) ? $data['install_command'] === null ? null : (string) $data['install_command'] : OptionalValue::Missing,
            name: array_key_exists('name', $data) ? (string) $data['name'] : OptionalValue::Missing,
            post_release_command: array_key_exists('post_release_command', $data) ? $data['post_release_command'] === null ? null : (string) $data['post_release_command'] : OptionalValue::Missing,
            publish_directory: array_key_exists('publish_directory', $data) ? $data['publish_directory'] === null ? null : (string) $data['publish_directory'] : OptionalValue::Missing,
            release_command: array_key_exists('release_command', $data) ? $data['release_command'] === null ? null : (string) $data['release_command'] : OptionalValue::Missing,
            repository: array_key_exists('repository', $data) ? $data['repository'] === null ? null : (string) $data['repository'] : OptionalValue::Missing,
            repository_id: array_key_exists('repository_id', $data) ? $data['repository_id'] === null ? null : (string) $data['repository_id'] : OptionalValue::Missing,
            root_directory: array_key_exists('root_directory', $data) ? $data['root_directory'] === null ? null : (string) $data['root_directory'] : OptionalValue::Missing,
            shared_directories: array_key_exists('shared_directories', $data) ? $data['shared_directories'] === null ? null : array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_directories'])) : OptionalValue::Missing,
            shared_paths: array_key_exists('shared_paths', $data) ? $data['shared_paths'] === null ? null : array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_paths'])) : OptionalValue::Missing,
            site_id: array_key_exists('site_id', $data) ? $data['site_id'] === null ? null : (string) $data['site_id'] : OptionalValue::Missing,
            storage_id: array_key_exists('storage_id', $data) ? $data['storage_id'] === null ? null : (string) $data['storage_id'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->branch !== OptionalValue::Missing) {
            $data['branch'] = $this->branch;
        }
        if ($this->build_command !== OptionalValue::Missing) {
            $data['build_command'] = $this->build_command === null ? null : $this->build_command;
        }
        if ($this->build_group_id !== OptionalValue::Missing) {
            $data['build_group_id'] = $this->build_group_id === null ? null : $this->build_group_id;
        }
        if ($this->builds_to_keep !== OptionalValue::Missing) {
            $data['builds_to_keep'] = $this->builds_to_keep;
        }
        if ($this->clean_node_modules !== OptionalValue::Missing) {
            $data['clean_node_modules'] = $this->clean_node_modules;
        }
        if ($this->deploy_path !== OptionalValue::Missing) {
            $data['deploy_path'] = $this->deploy_path === null ? null : $this->deploy_path;
        }
        if ($this->deploy_type !== OptionalValue::Missing) {
            $data['deploy_type'] = $this->deploy_type->value;
        }
        if ($this->git_connection_id !== OptionalValue::Missing) {
            $data['git_connection_id'] = $this->git_connection_id === null ? null : $this->git_connection_id;
        }
        if ($this->git_repository_id !== OptionalValue::Missing) {
            $data['git_repository_id'] = $this->git_repository_id === null ? null : $this->git_repository_id;
        }
        if ($this->health_check_path !== OptionalValue::Missing) {
            $data['health_check_path'] = $this->health_check_path === null ? null : $this->health_check_path;
        }
        if ($this->install_command !== OptionalValue::Missing) {
            $data['install_command'] = $this->install_command === null ? null : $this->install_command;
        }
        if ($this->name !== OptionalValue::Missing) {
            $data['name'] = $this->name;
        }
        if ($this->post_release_command !== OptionalValue::Missing) {
            $data['post_release_command'] = $this->post_release_command === null ? null : $this->post_release_command;
        }
        if ($this->publish_directory !== OptionalValue::Missing) {
            $data['publish_directory'] = $this->publish_directory === null ? null : $this->publish_directory;
        }
        if ($this->release_command !== OptionalValue::Missing) {
            $data['release_command'] = $this->release_command === null ? null : $this->release_command;
        }
        if ($this->repository !== OptionalValue::Missing) {
            $data['repository'] = $this->repository === null ? null : $this->repository;
        }
        if ($this->repository_id !== OptionalValue::Missing) {
            $data['repository_id'] = $this->repository_id === null ? null : $this->repository_id;
        }
        if ($this->root_directory !== OptionalValue::Missing) {
            $data['root_directory'] = $this->root_directory === null ? null : $this->root_directory;
        }
        if ($this->shared_directories !== OptionalValue::Missing) {
            $data['shared_directories'] = $this->shared_directories === null ? null : $this->shared_directories;
        }
        if ($this->shared_paths !== OptionalValue::Missing) {
            $data['shared_paths'] = $this->shared_paths === null ? null : $this->shared_paths;
        }
        if ($this->site_id !== OptionalValue::Missing) {
            $data['site_id'] = $this->site_id === null ? null : $this->site_id;
        }
        if ($this->storage_id !== OptionalValue::Missing) {
            $data['storage_id'] = $this->storage_id === null ? null : $this->storage_id;
        }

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
