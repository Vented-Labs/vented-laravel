<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class EnvironmentTrafficData
{
    /**
     * @param  list<TrafficDomainData>  $domains
     * @param  list<TrafficPointData>  $series
     */
    public function __construct(
        public ?string $app_id,
        public bool $available,
        public ?string $domain,
        public array $domains,
        public string $environment_name,
        public string $environment_slug,
        public string $id,
        public TrafficPathPanelsData $paths,
        public bool $paths_available,
        public int $paths_retention_days,
        public string $project_id,
        public string $range,
        public array $series,
        public TrafficSummaryData $summary,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_id: $data['app_id'] === null ? null : (string) $data['app_id'],
            available: (bool) $data['available'],
            domain: $data['domain'] === null ? null : (string) $data['domain'],
            domains: array_map(static fn (mixed $value): TrafficDomainData => TrafficDomainData::fromArray(self::objectValue($value)), self::listValue($data['domains'])),
            environment_name: (string) $data['environment_name'],
            environment_slug: (string) $data['environment_slug'],
            id: (string) $data['id'],
            paths: TrafficPathPanelsData::fromArray(self::objectValue($data['paths'])),
            paths_available: (bool) $data['paths_available'],
            paths_retention_days: (int) $data['paths_retention_days'],
            project_id: (string) $data['project_id'],
            range: (string) $data['range'],
            series: array_map(static fn (mixed $value): TrafficPointData => TrafficPointData::fromArray(self::objectValue($value)), self::listValue($data['series'])),
            summary: TrafficSummaryData::fromArray(self::objectValue($data['summary'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_id'] = $this->app_id === null ? null : $this->app_id;
        $data['available'] = $this->available;
        $data['domain'] = $this->domain === null ? null : $this->domain;
        $data['domains'] = array_map(static fn (TrafficDomainData $value) => $value->toArray(), $this->domains);
        $data['environment_name'] = $this->environment_name;
        $data['environment_slug'] = $this->environment_slug;
        $data['id'] = $this->id;
        $data['paths'] = $this->paths->toArray();
        $data['paths_available'] = $this->paths_available;
        $data['paths_retention_days'] = $this->paths_retention_days;
        $data['project_id'] = $this->project_id;
        $data['range'] = $this->range;
        $data['series'] = array_map(static fn (TrafficPointData $value) => $value->toArray(), $this->series);
        $data['summary'] = $this->summary->toArray();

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
