<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\UpdateZoneEdgeSettingsData;
use Vented\Data\ZoneEdgeSettingsData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class DnsZoneProviderEdgeSettingsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Read edge TLS, security, and cache settings for a linked zone
     *
     * Operation: projects.dns.zones.provider.edge-settings.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ZoneEdgeSettingsData>
     */
    public function find(string $project, string $zone, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/dns/zones/{zone}/provider/edge-settings')
            ->withPathParameters(['project' => $project, 'zone' => $zone])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ZoneEdgeSettingsData => ZoneEdgeSettingsData::fromArray(self::attributes($resource, false)));
    }

    /**
     * Update edge TLS, security, or cache settings for a linked zone
     *
     * Operation: projects.dns.zones.provider.edge-settings.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ZoneEdgeSettingsData>
     */
    public function update(string $project, string $zone, UpdateZoneEdgeSettingsData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/dns/zones/{zone}/provider/edge-settings')
            ->withPathParameters(['project' => $project, 'zone' => $zone])
            ->withBody([
                'data' => [
                    'type' => 'zone_edge_settings',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ZoneEdgeSettingsData => ZoneEdgeSettingsData::fromArray(self::attributes($resource, false)));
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
