<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\SecurityListView;

final readonly class AppSecurityData
{
    /**
     * @param  list<AppDependencyData>  $dependencies
     * @param  list<FormOption>  $ecosystems
     * @param  list<MalwareFindingData>  $findings
     * @param  list<FormOption>  $protection_statuses
     * @param  list<AppVulnerabilityData>  $vulnerabilities
     */
    public function __construct(
        public bool $advisories_available,
        public bool $available,
        public array $dependencies,
        public ?string $dependencies_checked_at,
        public ?string $detected_software,
        public array $ecosystems,
        public string $environment_slug,
        public array $findings,
        public string $id,
        public ?string $inventory_source,
        public ?string $last_full_scan_at,
        public int $open_malware_count,
        public SecurityListPageData $page,
        public PhpProtectionSummaryData $php_protection,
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
            available: (bool) $data['available'],
            dependencies: array_map(static fn (mixed $value): AppDependencyData => AppDependencyData::fromArray(self::objectValue($value)), self::listValue($data['dependencies'])),
            dependencies_checked_at: $data['dependencies_checked_at'] === null ? null : (string) $data['dependencies_checked_at'],
            detected_software: $data['detected_software'] === null ? null : (string) $data['detected_software'],
            ecosystems: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['ecosystems'])),
            environment_slug: (string) $data['environment_slug'],
            findings: array_map(static fn (mixed $value): MalwareFindingData => MalwareFindingData::fromArray(self::objectValue($value)), self::listValue($data['findings'])),
            id: (string) $data['id'],
            inventory_source: $data['inventory_source'] === null ? null : (string) $data['inventory_source'],
            last_full_scan_at: $data['last_full_scan_at'] === null ? null : (string) $data['last_full_scan_at'],
            open_malware_count: (int) $data['open_malware_count'],
            page: SecurityListPageData::fromArray(self::objectValue($data['page'])),
            php_protection: PhpProtectionSummaryData::fromArray(self::objectValue($data['php_protection'])),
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
        $data['available'] = $this->available;
        $data['dependencies'] = array_map(static fn (AppDependencyData $value) => $value->toArray(), $this->dependencies);
        $data['dependencies_checked_at'] = $this->dependencies_checked_at === null ? null : $this->dependencies_checked_at;
        $data['detected_software'] = $this->detected_software === null ? null : $this->detected_software;
        $data['ecosystems'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->ecosystems);
        $data['environment_slug'] = $this->environment_slug;
        $data['findings'] = array_map(static fn (MalwareFindingData $value) => $value->toArray(), $this->findings);
        $data['id'] = $this->id;
        $data['inventory_source'] = $this->inventory_source === null ? null : $this->inventory_source;
        $data['last_full_scan_at'] = $this->last_full_scan_at === null ? null : $this->last_full_scan_at;
        $data['open_malware_count'] = $this->open_malware_count;
        $data['page'] = $this->page->toArray();
        $data['php_protection'] = $this->php_protection->toArray();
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
