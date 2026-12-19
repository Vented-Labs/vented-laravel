<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\GitFrameworkDetectionData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class FrameworkDetectionResource
{
    public function __construct(private Vented $client) {}

    /**
     * Detect a repository's framework
     *
     * Operation: projects.framework-detection.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<GitFrameworkDetectionData>
     */
    public function find(string $project, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/framework-detection')
            ->withPathParameters(['project' => $project])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): GitFrameworkDetectionData => GitFrameworkDetectionData::fromArray(self::attributes($resource, true)));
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
