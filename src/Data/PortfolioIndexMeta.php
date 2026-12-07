<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PortfolioIndexMeta
{
    /**
     * @param  list<FormOption>  $environments
     * @param  list<FormOption>  $statuses
     * @param  list<string>  $tags
     */
    public function __construct(
        public ?string $add_app_url,
        public array $environments,
        public bool $has_non_production,
        public int $locked_projects,
        public array $statuses,
        public array $tags,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            add_app_url: $data['add_app_url'] === null ? null : (string) $data['add_app_url'],
            environments: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['environments'])),
            has_non_production: (bool) $data['has_non_production'],
            locked_projects: (int) $data['locked_projects'],
            statuses: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['statuses'])),
            tags: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['tags'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['add_app_url'] = $this->add_app_url === null ? null : $this->add_app_url;
        $data['environments'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->environments);
        $data['has_non_production'] = $this->has_non_production;
        $data['locked_projects'] = $this->locked_projects;
        $data['statuses'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->statuses);
        $data['tags'] = $this->tags;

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
