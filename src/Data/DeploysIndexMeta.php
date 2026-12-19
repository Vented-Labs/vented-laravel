<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DeploysIndexMeta
{
    /**
     * @param  list<RecentSiteDeploymentData>  $site_deployments
     */
    public function __construct(
        public DeploysIndexMetaFormOptions $form_options,
        public array $site_deployments,
        public ?DeploysIndexMetaStats $stats,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            form_options: DeploysIndexMetaFormOptions::fromArray(self::objectValue($data['form_options'])),
            site_deployments: array_map(static fn (mixed $value): RecentSiteDeploymentData => RecentSiteDeploymentData::fromArray(self::objectValue($value)), self::listValue($data['site_deployments'])),
            stats: $data['stats'] === null ? null : DeploysIndexMetaStats::fromArray(self::objectValue($data['stats'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['form_options'] = $this->form_options->toArray();
        $data['site_deployments'] = array_map(static fn (RecentSiteDeploymentData $value) => $value->toArray(), $this->site_deployments);
        $data['stats'] = $this->stats === null ? null : $this->stats->toArray();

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
