<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TrafficDomainData
{
    public function __construct(
        public string $app_id,
        public string $app_name,
        public ?string $app_url,
        public string $binding_id,
        public string $hostname,
        public float $share_percent,
        public TrafficSummaryData $summary,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_id: (string) $data['app_id'],
            app_name: (string) $data['app_name'],
            app_url: $data['app_url'] === null ? null : (string) $data['app_url'],
            binding_id: (string) $data['binding_id'],
            hostname: (string) $data['hostname'],
            share_percent: (float) $data['share_percent'],
            summary: TrafficSummaryData::fromArray(self::objectValue($data['summary'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_id'] = $this->app_id;
        $data['app_name'] = $this->app_name;
        $data['app_url'] = $this->app_url === null ? null : $this->app_url;
        $data['binding_id'] = $this->binding_id;
        $data['hostname'] = $this->hostname;
        $data['share_percent'] = $this->share_percent;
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
}
