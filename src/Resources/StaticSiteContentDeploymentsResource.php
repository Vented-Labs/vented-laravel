<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\SiteDeploymentData;
use Vented\Data\StoreSiteDeploymentData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class StaticSiteContentDeploymentsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Create a static site deployment
     *
     * Operation: projects.static-sites.content.deployments.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<SiteDeploymentData>
     */
    public function create(string $project, string $environment, string $staticSite, StoreSiteDeploymentData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/static-sites/{staticSite}/content/deployments')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withBody([
                'data' => [
                    'type' => 'site_deployments',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): SiteDeploymentData => SiteDeploymentData::fromArray(self::attributes($resource, true)));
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
