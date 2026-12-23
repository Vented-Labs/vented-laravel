<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\PushDeviceData;
use Vented\Data\StorePushDeviceData;
use Vented\Results\NoContentResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class PushDevicesResource
{
    public function __construct(private Vented $client) {}

    /**
     * Register a mobile device for push notifications
     *
     * Operation: account.push-devices.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<PushDeviceData>
     */
    public function create(StorePushDeviceData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/account/push-devices')
            ->withBody([
                'data' => [
                    'type' => 'push_devices',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): PushDeviceData => PushDeviceData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Unregister a mobile push device
     *
     * Operation: account.push-devices.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $device, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/account/push-devices/{device}')
            ->withPathParameters(['device' => $device])
            ->withQuery($query);

        return $operation->noContent();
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
