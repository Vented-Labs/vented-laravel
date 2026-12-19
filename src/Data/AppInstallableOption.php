<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\InstallableType;

final readonly class AppInstallableOption
{
    /**
     * @param  list<string>  $keywords
     * @param  list<FormSchemaField>  $schema
     * @param  list<string>  $tags
     * @param  list<AppVersionOption>  $version_options
     * @param  list<string>  $versions
     */
    public function __construct(
        public ?string $description,
        public ?AppRuntimeGroupOption $group,
        public ?string $icon,
        public string $identifier,
        public int $installed_count,
        public array $keywords,
        public string $name,
        public array $schema,
        public ?AppCatalogSection $section,
        public array $tags,
        public InstallableType $type,
        public array $version_options,
        public array $versions,
        public ?string $warning,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: $data['description'] === null ? null : (string) $data['description'],
            group: $data['group'] === null ? null : AppRuntimeGroupOption::fromArray(self::objectValue($data['group'])),
            icon: $data['icon'] === null ? null : (string) $data['icon'],
            identifier: (string) $data['identifier'],
            installed_count: (int) $data['installed_count'],
            keywords: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['keywords'])),
            name: (string) $data['name'],
            schema: array_map(static fn (mixed $value): FormSchemaField => FormSchemaField::fromArray(self::objectValue($value)), self::listValue($data['schema'])),
            section: $data['section'] === null ? null : AppCatalogSection::fromArray(self::objectValue($data['section'])),
            tags: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['tags'])),
            type: InstallableType::from((string) $data['type']),
            version_options: array_map(static fn (mixed $value): AppVersionOption => AppVersionOption::fromArray(self::objectValue($value)), self::listValue($data['version_options'])),
            versions: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['versions'])),
            warning: $data['warning'] === null ? null : (string) $data['warning'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['description'] = $this->description === null ? null : $this->description;
        $data['group'] = $this->group === null ? null : $this->group->toArray();
        $data['icon'] = $this->icon === null ? null : $this->icon;
        $data['identifier'] = $this->identifier;
        $data['installed_count'] = $this->installed_count;
        $data['keywords'] = $this->keywords;
        $data['name'] = $this->name;
        $data['schema'] = array_map(static fn (FormSchemaField $value) => $value->toArray(), $this->schema);
        $data['section'] = $this->section === null ? null : $this->section->toArray();
        $data['tags'] = $this->tags;
        $data['type'] = $this->type->value;
        $data['version_options'] = array_map(static fn (AppVersionOption $value) => $value->toArray(), $this->version_options);
        $data['versions'] = $this->versions;
        $data['warning'] = $this->warning === null ? null : $this->warning;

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
