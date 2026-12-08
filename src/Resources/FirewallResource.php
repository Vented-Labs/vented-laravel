<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\FirewallData;
use Vented\Data\UpdateFirewallData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class FirewallResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show the firewall
     *
     * Operation: projects.firewall.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<FirewallData>
     */
    public function find(string $project, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/firewall')
            ->withPathParameters(['project' => $project])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): FirewallData => FirewallData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Update the firewall
     *
     * Operation: projects.firewall.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<FirewallData>
     */
    public function update(string $project, UpdateFirewallData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/firewall')
            ->withPathParameters(['project' => $project])
            ->withBody([
                'data' => [
                    'type' => 'firewalls',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): FirewallData => FirewallData::fromArray(self::attributes($resource, true)));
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
