<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\BlockStorageData;
use Vented\Data\StoreBlockStorageData;
use Vented\Data\UpdateBlockStorageData;
use Vented\Results\CollectionResult;
use Vented\Results\NoContentResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class BlockStoragesResource
{
    public function __construct(private Vented $client) {}

    /**
     * Create a block storage volume
     *
     * Operation: projects.block-storages.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<BlockStorageData>
     */
    public function create(string $project, string $environment, StoreBlockStorageData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/block-storages')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'block_storages',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): BlockStorageData => BlockStorageData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Delete a block storage volume
     *
     * Operation: projects.block-storages.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $project, string $environment, string $storage, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/projects/{project}/{environment}/block-storages/{storage}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'storage' => $storage])
            ->withQuery($query);

        return $operation->noContent();
    }

    /**
     * Erase a block storage volume
     *
     * Operation: projects.block-storages.erase
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<BlockStorageData>
     */
    public function erase(string $project, string $environment, string $storage, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/block-storages/{storage}/erase')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'storage' => $storage])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): BlockStorageData => BlockStorageData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show block storage overview
     *
     * Operation: projects.block-storages.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<BlockStorageData>
     */
    public function find(string $project, string $environment, string $storage, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/block-storages/{storage}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'storage' => $storage])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): BlockStorageData => BlockStorageData::fromArray(self::attributes($resource, true)));
    }

    /**
     * List block storage volumes for an environment
     *
     * Operation: projects.block-storages.index
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<BlockStorageData>
     */
    public function list(string $project, string $environment, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/block-storages')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): BlockStorageData => BlockStorageData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Grow a block storage volume
     *
     * Operation: projects.block-storages.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<BlockStorageData>
     */
    public function update(string $project, string $environment, string $storage, UpdateBlockStorageData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/{environment}/block-storages/{storage}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'storage' => $storage])
            ->withBody([
                'data' => [
                    'type' => 'block_storages',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): BlockStorageData => BlockStorageData::fromArray(self::attributes($resource, true)));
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
