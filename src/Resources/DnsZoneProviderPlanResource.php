<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\DnsSyncPlanData;
use Vented\Results\CollectionResult;
use Vented\Vented;

final readonly class DnsZoneProviderPlanResource
{
    public function __construct(private Vented $client) {}

    /**
     * Preview DNS provider sync plan
     *
     * Operation: projects.dns.zones.provider.plan
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<DnsSyncPlanData>
     */
    public function list(string $project, string $zone, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/dns/zones/{zone}/provider/sync-plan')
            ->withPathParameters(['project' => $project, 'zone' => $zone])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): DnsSyncPlanData => DnsSyncPlanData::fromArray(self::attributes($resource, false)));
    }

    /**
     * @param  array<string, mixed>  $resource
     * @return array<string, mixed>
     */
    private static function attributes(array $resource, bool $includeId): array
    {
        $attributes = $resource['attributes'] ?? null;

        if (! is_array($attributes) || array_is_list($attributes)) {
            throw new \UnexpectedValueException('The JSON:API resource attributes must be an object.');
        }

        if ($includeId) {
            $id = $resource['id'] ?? null;

            if (! is_string($id)) {
                throw new \UnexpectedValueException('The JSON:API resource id must be a string.');
            }

            $attributes['id'] = $id;
        }

        return $attributes;
    }
}
