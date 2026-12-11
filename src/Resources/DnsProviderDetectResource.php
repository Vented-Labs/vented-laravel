<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\DetectedDnsProviderData;
use Vented\Results\CollectionResult;
use Vented\Vented;

final readonly class DnsProviderDetectResource
{
    public function __construct(private Vented $client) {}

    /**
     * Detect a domain’s authoritative DNS provider
     *
     * Operation: projects.dns.provider-detect.index
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<DetectedDnsProviderData>
     */
    public function list(string $project, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/dns/provider-detect')
            ->withPathParameters(['project' => $project])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): DetectedDnsProviderData => DetectedDnsProviderData::fromArray(self::attributes($resource, false)));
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
