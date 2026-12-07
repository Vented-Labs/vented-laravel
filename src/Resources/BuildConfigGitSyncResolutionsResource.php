<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\DeployData;
use Vented\Data\StoreGitSyncResolutionData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class BuildConfigGitSyncResolutionsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Resolve sync conflicts and deploy
     *
     * Operation: projects.build-configs.git-sync.resolutions.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<DeployData>
     */
    public function create(string $project, string $environment, string $buildConfig, StoreGitSyncResolutionData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/build-configs/{buildConfig}/git-sync/resolutions')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'buildConfig' => $buildConfig])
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
