<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\ServiceData;
use Vented\Results\CollectionResult;
use Vented\Vented;

final readonly class StaticSiteSettingsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show static site settings
     *
     * Operation: projects.static-sites.settings
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<ServiceData>
     */
    public function list(string $project, string $environment, string $staticSite, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/static-sites/{staticSite}/settings')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'staticSite' => $staticSite])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): ServiceData => ServiceData::fromArray(self::attributes($resource, true)));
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
