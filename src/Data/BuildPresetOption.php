<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\BuildPreset;
use Vented\Enums\DeployType;

final readonly class BuildPresetOption
{
    /**
     * @param  list<string>  $shared_directories
     * @param  list<string>  $shared_paths
     * @param  array<string, mixed>  $variables
     */
    public function __construct(
        public ?string $build_command,
        public DeployType $deploy_type,
        public ?string $health_check_path,
        public string $icon,
        public ?string $install_command,
        public string $label,
        public ?string $post_release_command,
        public ?string $publish_directory,
        public ?string $release_command,
        public array $shared_directories,
        public array $shared_paths,
        public BuildPreset $value,
        public array $variables,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            build_command: $data['build_command'] === null ? null : (string) $data['build_command'],
            deploy_type: DeployType::from((string) $data['deploy_type']),
            health_check_path: $data['health_check_path'] === null ? null : (string) $data['health_check_path'],
            icon: (string) $data['icon'],
            install_command: $data['install_command'] === null ? null : (string) $data['install_command'],
            label: (string) $data['label'],
            post_release_command: $data['post_release_command'] === null ? null : (string) $data['post_release_command'],
            publish_directory: $data['publish_directory'] === null ? null : (string) $data['publish_directory'],
            release_command: $data['release_command'] === null ? null : (string) $data['release_command'],
            shared_directories: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_directories'])),
            shared_paths: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['shared_paths'])),
            value: BuildPreset::from((string) $data['value']),
            variables: self::objectValue($data['variables']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['build_command'] = $this->build_command === null ? null : $this->build_command;
        $data['deploy_type'] = $this->deploy_type->value;
        $data['health_check_path'] = $this->health_check_path === null ? null : $this->health_check_path;
        $data['icon'] = $this->icon;
        $data['install_command'] = $this->install_command === null ? null : $this->install_command;
        $data['label'] = $this->label;
        $data['post_release_command'] = $this->post_release_command === null ? null : $this->post_release_command;
        $data['publish_directory'] = $this->publish_directory === null ? null : $this->publish_directory;
        $data['release_command'] = $this->release_command === null ? null : $this->release_command;
        $data['shared_directories'] = $this->shared_directories;
        $data['shared_paths'] = $this->shared_paths;
        $data['value'] = $this->value->value;
        $data['variables'] = $this->variables;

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
