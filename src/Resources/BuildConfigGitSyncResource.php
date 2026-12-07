<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\GitSyncData;
use Vented\Data\UpdateGitSyncData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class BuildConfigGitSyncResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show a build configuration's Two-Way Git Sync
     *
     * Operation: projects.build-configs.git-sync.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<GitSyncData>
     */
    public function find(string $project, string $environment, string $buildConfig, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/build-configs/{buildConfig}/git-sync')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'buildConfig' => $buildConfig])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): GitSyncData => GitSyncData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Turn Two-Way Git Sync on or off
     *
     * Operation: projects.build-configs.git-sync.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<GitSyncData>
     */
    public function update(string $project, string $environment, string $buildConfig, UpdateGitSyncData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/{environment}/build-configs/{buildConfig}/git-sync')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'buildConfig' => $buildConfig])
            ->withBody([
                'data' => [
                    'type' => 'git_syncs',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): GitSyncData => GitSyncData::fromArray(self::attributes($resource, true)));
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
