<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\EnvironmentTrafficData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class TrafficResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show environment traffic
     *
     * Operation: projects.traffic.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<EnvironmentTrafficData>
     */
    public function find(string $project, string $environment, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/traffic')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): EnvironmentTrafficData => EnvironmentTrafficData::fromArray(self::attributes($resource, true)));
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
