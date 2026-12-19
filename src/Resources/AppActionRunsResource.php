<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\ActionRunData;
use Vented\Data\StoreActionRunData;
use Vented\Results\CollectionResult;
use Vented\Results\NoContentResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class AppActionRunsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Run a built-in action
     *
     * Operation: projects.apps.action-runs.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ActionRunData>
     */
    public function create(string $project, string $environment, string $app, StoreActionRunData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/action-runs')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withBody([
                'data' => [
                    'type' => 'action_runs',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ActionRunData => ActionRunData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Cancel a queued action
     *
     * Operation: projects.apps.action-runs.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $project, string $environment, string $app, string $run, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/projects/{project}/{environment}/apps/{app}/action-runs/{run}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app, 'run' => $run])
            ->withQuery($query);

        return $operation->noContent();
    }

    /**
     * Show an action run
     *
     * Operation: projects.apps.action-runs.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ActionRunData>
     */
    public function find(string $project, string $environment, string $app, string $run, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/action-runs/{run}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app, 'run' => $run])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ActionRunData => ActionRunData::fromArray(self::attributes($resource, true)));
    }

    /**
     * List recent action runs
     *
     * Operation: projects.apps.action-runs.index
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<ActionRunData>
     */
    public function list(string $project, string $environment, string $app, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/action-runs')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): ActionRunData => ActionRunData::fromArray(self::attributes($resource, true)));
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
