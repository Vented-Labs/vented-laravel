<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\ProjectSecurityData;
use Vented\Results\NoContentResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class SecurityResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show project security
     *
     * Operation: projects.security.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ProjectSecurityData>
     */
    public function find(string $project, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/security')
            ->withPathParameters(['project' => $project])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ProjectSecurityData => ProjectSecurityData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Refresh project dependency index
     *
     * Operation: projects.security.refresh
     *
     * @param  array<string, mixed>  $query
     */
    public function refresh(string $project, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/security/refresh')
            ->withPathParameters(['project' => $project])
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
