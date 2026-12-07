<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\SiteDeploymentData;
use Vented\Results\CollectionResult;
use Vented\Vented;

final readonly class StaticSiteDeploymentsResource
{
    public function __construct(private Vented $client) {}

    /**
     * List a static site's deployments
     *
     * Operation: projects.static-sites.deployments
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<SiteDeploymentData>
     */
    public function list(string $project, string $environment, string $staticSite, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/static-sites/{staticSite}/deployments')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): SiteDeploymentData => SiteDeploymentData::fromArray(self::attributes($resource, true)));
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
