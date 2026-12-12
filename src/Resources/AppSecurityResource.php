<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Results\NoContentResult;
use Vented\Vented;

final readonly class AppSecurityResource
{
    public function __construct(private Vented $client) {}

    /**
     * Refresh app dependency index
     *
     * Operation: projects.apps.security.refresh
     *
     * @param  array<string, mixed>  $query
     */
    public function refresh(string $project, string $environment, string $app, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/security/refresh')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->noContent();
    }
}
