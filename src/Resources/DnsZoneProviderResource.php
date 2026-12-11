<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\DnsZoneData;
use Vented\Data\SyncZoneDnsRecordsData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class DnsZoneProviderResource
{
    public function __construct(private Vented $client) {}

    /**
     * Sync required DNS records to the linked provider
     *
     * Operation: projects.dns.zones.provider.sync
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<DnsZoneData>
     */
    public function sync(string $project, string $zone, SyncZoneDnsRecordsData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/dns/zones/{zone}/provider/sync')
            ->withPathParameters(['project' => $project, 'zone' => $zone])
            ->withBody([
                'data' => [
                    'type' => 'dns_zones',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): DnsZoneData => DnsZoneData::fromArray(self::attributes($resource, true)));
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
