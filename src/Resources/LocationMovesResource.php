<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\EnvironmentMoveData;
use Vented\Data\EnvironmentMovePreflightData;
use Vented\Data\RequestEnvironmentMoveData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class LocationMovesResource
{
    public function __construct(private Vented $client) {}

    /**
     * Cancel an environment region move
     *
     * Operation: projects.location-moves.cancel
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<EnvironmentMoveData>
     */
    public function cancel(string $project, string $environment, string $move, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/location-moves/{move}/cancel')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'move' => $move])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): EnvironmentMoveData => EnvironmentMoveData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Move an environment to another region
     *
     * Operation: projects.location-moves.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<EnvironmentMoveData>
     */
    public function create(string $project, string $environment, RequestEnvironmentMoveData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/location-moves')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'environment_moves',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): EnvironmentMoveData => EnvironmentMoveData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Preflight an environment region move
     *
     * Operation: projects.location-moves.preflight
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<EnvironmentMovePreflightData>
     */
    public function preflight(string $project, string $environment, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/location-moves/preflight')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): EnvironmentMovePreflightData => EnvironmentMovePreflightData::fromArray(self::attributes($resource, true)));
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
