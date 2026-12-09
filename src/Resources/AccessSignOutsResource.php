<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\AccessData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class AccessSignOutsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Sign everyone out
     *
     * Operation: projects.access.sign-outs.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AccessData>
     */
    public function create(string $project, string $accessPolicy, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/access/{accessPolicy}/sign-outs')
            ->withPathParameters(['project' => $project, 'accessPolicy' => $accessPolicy])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AccessData => AccessData::fromArray(self::attributes($resource, true)));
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
