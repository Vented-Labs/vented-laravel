<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\PrivateNetworkConnectionData;
use Vented\Data\UpdatePrivateNetworkData;
use Vented\Results\NoContentResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class PrivateNetworkResource
{
    public function __construct(private Vented $client) {}

    /**
     * Disconnect private network
     *
     * Operation: projects.private-network.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $project, string $environment, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/projects/{project}/{environment}/private-network')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->noContent();
    }

    /**
     * Show private network configuration and status
     *
     * Operation: projects.private-network.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<PrivateNetworkConnectionData>
     */
    public function find(string $project, string $environment, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/private-network')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): PrivateNetworkConnectionData => PrivateNetworkConnectionData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Configure private network ingress and egress
     *
     * Operation: projects.private-network.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<PrivateNetworkConnectionData>
     */
    public function update(string $project, string $environment, UpdatePrivateNetworkData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PUT', '/projects/{project}/{environment}/private-network')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'private_network',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): PrivateNetworkConnectionData => PrivateNetworkConnectionData::fromArray(self::attributes($resource, true)));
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
