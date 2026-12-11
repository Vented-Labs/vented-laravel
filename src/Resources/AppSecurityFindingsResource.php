<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\AppSecurityData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class AppSecurityFindingsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Mark a finding as not malware
     *
     * Operation: projects.apps.security.findings.not-malware
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppSecurityData>
     */
    public function notMalware(string $project, string $environment, string $app, string $finding, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/security/findings/{finding}/not-malware')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app, 'finding' => $finding])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppSecurityData => AppSecurityData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Quarantine a malware finding
     *
     * Operation: projects.apps.security.findings.quarantine
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppSecurityData>
     */
    public function quarantine(string $project, string $environment, string $app, string $finding, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/security/findings/{finding}/quarantine')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app, 'finding' => $finding])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppSecurityData => AppSecurityData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Restore a quarantined file
     *
     * Operation: projects.apps.security.findings.restore
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppSecurityData>
     */
    public function restore(string $project, string $environment, string $app, string $finding, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/security/findings/{finding}/restore')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app, 'finding' => $finding])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppSecurityData => AppSecurityData::fromArray(self::attributes($resource, true)));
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
