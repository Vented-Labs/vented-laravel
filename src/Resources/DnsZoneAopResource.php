<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\DnsZoneData;
use Vented\Data\UpdateZoneAopData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class DnsZoneAopResource
{
    public function __construct(private Vented $client) {}

    /**
     * Toggle Authenticated Origin Pulls (mTLS) for a zone
     *
     * Operation: projects.dns.zones.aop.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<DnsZoneData>
     */
    public function update(string $project, string $zone, UpdateZoneAopData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PUT', '/projects/{project}/dns/zones/{zone}/authenticated-origin-pulls')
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
