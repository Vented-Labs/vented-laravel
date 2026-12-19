<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DeployTriggerType;
use Vented\Enums\DeployType;

final readonly class BuildConfigData
{
    /**
     * @param  list<string>  $shared_directories
     * @param  list<string>  $shared_paths
     * @param  array<string, mixed>  $trigger_type_labels
     * @param  list<DeployTriggerType>  $trigger_types
     */
    public function __construct(
        public string $branch,
        public ?string $build_command,
        public int $builds_to_keep,
        public bool $clean_node_modules,
        public string $created_at,
        public ?string $deploy_path,
        public DeployType $deploy_type,
        public ?GitRepositoryRef $git_repository,
        public bool $git_sync,
        public ?NamedOption $group,
        public ?string $health_check_path,
        public string $id,
        public ?string $install_command,
        public ?DeployBuildRef $latest_build,
        public string $name,
        public ?string $post_release_command,
        public ?string $publish_directory,
        public ?string $release_command,
        public string $repository,
        public string $root_directory,
        public array $shared_directories,
        public array $shared_paths,
        public ?string $site_id,
        public ?BuildConfigStorage $storage,
        public array $trigger_type_labels,
        public array $trigger_types,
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
            clean_node_modules: (bool) $data['clean_node_modules'],
            created_at: (string) $data['created_at'],
            deploy_path: $data['deploy_path'] === null ? null : (string) $data['deploy_path'],
            deploy_type: DeployType::from((string) $data['deploy_type']),
            git_repository: $data['git_repository'] === null ? null : GitRepositoryRef::fromArray(self::objectValue($data['git_repository'])),
            git_sync: (bool) $data['git_sync'],
            group: $data['group'] === null ? null : NamedOption::fromArray(self::objectValue($data['group'])),
            health_check_path: $data['health_check_path'] === null ? null : (string) $data['health_check_path'],
            id: (string) $data['id'],
            install_command: $data['install_command'] === null ? null : (string) $data['install_command'],
            latest_build: $data['latest_build'] === null ? null : DeployBuildRef::fromArray(self::objectValue($data['latest_build'])),
            name: (string) $data['name'],
            post_release_command: $data['post_release_command'] === null ? null : (string) $data['post_release_command'],
            publish_directory: $data['publish_directory'] === null ? null : (string) $data['publish_directory'],
            release_command: $data['release_command'] === null ? null : (string) $data['release_command'],
            repository: (string) $data['repository'],
            root_directory: (string) $data['root_directory'],
            shared_directories: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_directories'])),
            shared_paths: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_paths'])),
            site_id: $data['site_id'] === null ? null : (string) $data['site_id'],
            storage: $data['storage'] === null ? null : BuildConfigStorage::fromArray(self::objectValue($data['storage'])),
            trigger_type_labels: self::objectValue($data['trigger_type_labels']),
            trigger_types: array_map(static fn (mixed $value): DeployTriggerType => DeployTriggerType::from((string) $value), self::listValue($data['trigger_types'])),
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
        $data['clean_node_modules'] = $this->clean_node_modules;
        $data['created_at'] = $this->created_at;
        $data['deploy_path'] = $this->deploy_path === null ? null : $this->deploy_path;
        $data['deploy_type'] = $this->deploy_type->value;
        $data['git_repository'] = $this->git_repository === null ? null : $this->git_repository->toArray();
        $data['git_sync'] = $this->git_sync;
        $data['group'] = $this->group === null ? null : $this->group->toArray();
        $data['health_check_path'] = $this->health_check_path === null ? null : $this->health_check_path;
        $data['id'] = $this->id;
        $data['install_command'] = $this->install_command === null ? null : $this->install_command;
        $data['latest_build'] = $this->latest_build === null ? null : $this->latest_build->toArray();
        $data['name'] = $this->name;
        $data['post_release_command'] = $this->post_release_command === null ? null : $this->post_release_command;
        $data['publish_directory'] = $this->publish_directory === null ? null : $this->publish_directory;
        $data['release_command'] = $this->release_command === null ? null : $this->release_command;
        $data['repository'] = $this->repository;
        $data['root_directory'] = $this->root_directory;
        $data['shared_directories'] = $this->shared_directories;
        $data['shared_paths'] = $this->shared_paths;
        $data['site_id'] = $this->site_id === null ? null : $this->site_id;
        $data['storage'] = $this->storage === null ? null : $this->storage->toArray();
        $data['trigger_type_labels'] = $this->trigger_type_labels;
        $data['trigger_types'] = array_map(static fn (DeployTriggerType $value) => $value->value, $this->trigger_types);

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
