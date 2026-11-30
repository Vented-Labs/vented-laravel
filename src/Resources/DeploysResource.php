<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\DeployData;
use Vented\Data\StoreDeployData;
use Vented\Data\UpdateDeployData;
use Vented\Results\PaginatedResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class DeploysResource
{
    public function __construct(private Vented $client) {}

    /**
     * Cancel a deploy
     *
     * Operation: projects.deploys.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<DeployData>
     */
    public function cancel(string $project, string $environment, string $deploy, UpdateDeployData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/{environment}/deploys/{deploy}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'deploy' => $deploy])
            ->withBody([
                'data' => [
                    'type' => 'deploys',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): DeployData => DeployData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Fire a new deploy
     *
     * Operation: projects.deploys.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<DeployData>
     */
    public function create(string $project, string $environment, StoreDeployData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/deploys')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'deploys',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): DeployData => DeployData::fromArray(self::attributes($resource, true)));
    }

    /**
     * List deploys for an environment
     *
     * Operation: projects.deploys.index
     *
     * @param  array<string, mixed>  $query
     * @return PaginatedResult<DeployData>
     */
    public function list(string $project, string $environment, array $query = []): PaginatedResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/deploys')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->paginated(static fn (array $resource): DeployData => DeployData::fromArray(self::attributes($resource, true)));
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
