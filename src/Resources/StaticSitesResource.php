<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\ServiceData;
use Vented\Data\StoreServiceData;
use Vented\Data\UpdateStaticSiteData;
use Vented\Results\NoContentResult;
use Vented\Results\PaginatedResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class StaticSitesResource
{
    public function __construct(private Vented $client) {}

    /**
     * Create a static site
     *
     * Operation: projects.static-sites.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ServiceData>
     */
    public function create(string $project, string $environment, StoreServiceData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/static-sites')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'services',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ServiceData => ServiceData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Delete a static site
     *
     * Operation: projects.static-sites.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $project, string $environment, string $staticSite, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/projects/{project}/{environment}/static-sites/{staticSite}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withQuery($query);

        return $operation->noContent();
    }

    /**
     * Show a static site
     *
     * Operation: projects.static-sites.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ServiceData>
     */
    public function find(string $project, string $environment, string $staticSite, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/static-sites/{staticSite}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ServiceData => ServiceData::fromArray(self::attributes($resource, true)));
    }

    /**
     * List static sites for an environment
     *
     * Operation: projects.static-sites.index
     *
     * @param  array<string, mixed>  $query
     * @return PaginatedResult<ServiceData>
     */
    public function list(string $project, string $environment, array $query = []): PaginatedResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/static-sites')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->paginated(static fn (array $resource): ServiceData => ServiceData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show static site settings
     *
     * Operation: projects.static-sites.settings
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ServiceData>
     */
    public function settings(string $project, string $environment, string $staticSite, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/static-sites/{staticSite}/settings')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ServiceData => ServiceData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Update a static site
     *
     * Operation: projects.static-sites.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ServiceData>
     */
    public function update(string $project, string $environment, string $staticSite, UpdateStaticSiteData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/{environment}/static-sites/{staticSite}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withBody([
                'data' => [
                    'type' => 'services',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ServiceData => ServiceData::fromArray(self::attributes($resource, true)));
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
