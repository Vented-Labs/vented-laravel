<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\SiteContentGrantData;
use Vented\Data\StoreSiteContentGrantData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class StaticSiteContentGrantsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Grant uploads for a static site's files
     *
     * Operation: projects.static-sites.content.grants.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<SiteContentGrantData>
     */
    public function create(string $project, string $environment, string $staticSite, StoreSiteContentGrantData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/static-sites/{staticSite}/content/grants')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withBody([
                'data' => [
                    'type' => 'site_content_grants',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): SiteContentGrantData => SiteContentGrantData::fromArray(self::attributes($resource, true)));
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
