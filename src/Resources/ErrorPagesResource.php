<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\ErrorPagesData;
use Vented\Data\UpdateErrorPagesData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class ErrorPagesResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show error pages
     *
     * Operation: projects.error-pages.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ErrorPagesData>
     */
    public function find(string $project, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/error-pages')
            ->withPathParameters(['project' => $project])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ErrorPagesData => ErrorPagesData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Update error pages
     *
     * Operation: projects.error-pages.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<ErrorPagesData>
     */
    public function update(string $project, UpdateErrorPagesData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/error-pages')
            ->withPathParameters(['project' => $project])
            ->withBody([
                'data' => [
                    'type' => 'error_pages',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): ErrorPagesData => ErrorPagesData::fromArray(self::attributes($resource, true)));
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
