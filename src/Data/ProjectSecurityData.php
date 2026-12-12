<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\SecurityListView;

final readonly class ProjectSecurityData
{
    /**
     * @param  list<AppDependencyData>  $dependencies
     * @param  list<FormOption>  $ecosystems
     * @param  list<FormOption>  $protection_statuses
     * @param  list<AppVulnerabilityData>  $vulnerabilities
     */
    public function __construct(
        public bool $advisories_available,
        public int $apps_indexed,
        public int $apps_total,
        public bool $available,
        public StatusData $default_firewall_status,
        public array $dependencies,
        public array $ecosystems,
        public string $id,
        public ?string $last_checked_at,
        public SecurityListPageData $page,
        public string $project_id,
        public array $protection_statuses,
        public SecuritySummaryData $summary,
        public bool $truncated,
        public SecurityListView $view,
        public array $vulnerabilities,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            advisories_available: (bool) $data['advisories_available'],
            apps_indexed: (int) $data['apps_indexed'],
            apps_total: (int) $data['apps_total'],
            available: (bool) $data['available'],
            default_firewall_status: StatusData::fromArray(self::objectValue($data['default_firewall_status'])),
            dependencies: array_map(static fn (mixed $value): AppDependencyData => AppDependencyData::fromArray(self::objectValue($value)), self::listValue($data['dependencies'])),
            ecosystems: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['ecosystems'])),
            id: (string) $data['id'],
            last_checked_at: $data['last_checked_at'] === null ? null : (string) $data['last_checked_at'],
            page: SecurityListPageData::fromArray(self::objectValue($data['page'])),
            project_id: (string) $data['project_id'],
            protection_statuses: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['protection_statuses'])),
            summary: SecuritySummaryData::fromArray(self::objectValue($data['summary'])),
            truncated: (bool) $data['truncated'],
            view: SecurityListView::from((string) $data['view']),
            vulnerabilities: array_map(static fn (mixed $value): AppVulnerabilityData => AppVulnerabilityData::fromArray(self::objectValue($value)), self::listValue($data['vulnerabilities'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['advisories_available'] = $this->advisories_available;
        $data['apps_indexed'] = $this->apps_indexed;
        $data['apps_total'] = $this->apps_total;
        $data['available'] = $this->available;
        $data['default_firewall_status'] = $this->default_firewall_status->toArray();
        $data['dependencies'] = array_map(static fn (AppDependencyData $value) => $value->toArray(), $this->dependencies);
        $data['ecosystems'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->ecosystems);
        $data['id'] = $this->id;
        $data['last_checked_at'] = $this->last_checked_at === null ? null : $this->last_checked_at;
        $data['page'] = $this->page->toArray();
        $data['project_id'] = $this->project_id;
        $data['protection_statuses'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->protection_statuses);
        $data['summary'] = $this->summary->toArray();
        $data['truncated'] = $this->truncated;
        $data['view'] = $this->view->value;
        $data['vulnerabilities'] = array_map(static fn (AppVulnerabilityData $value) => $value->toArray(), $this->vulnerabilities);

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
