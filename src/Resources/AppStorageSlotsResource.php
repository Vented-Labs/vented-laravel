<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\AppStorageSlotsData;
use Vented\Data\AppStorageSlotsQueryData;
use Vented\Results\CollectionResult;
use Vented\Vented;

final readonly class AppStorageSlotsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Evaluate storage slots for a draft configuration
     *
     * Operation: projects.apps.storage-slots
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<AppStorageSlotsData>
     */
    public function list(string $project, string $environment, AppStorageSlotsQueryData $data, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/storage-slots')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'app_storage_slots',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): AppStorageSlotsData => AppStorageSlotsData::fromArray(self::attributes($resource, true)));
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
