<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Results\NoContentResult;
use Vented\Vented;

final readonly class GitRepositoryHostKeyResource
{
    public function __construct(private Vented $client) {}

    /**
     * Trust a repository's new SSH host key
     *
     * Operation: projects.git-repositories.host-key.trust
     *
     * @param  array<string, mixed>  $query
     */
    public function trust(string $project, string $gitRepository, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/git-repositories/{gitRepository}/host-key')
            ->withPathParameters(['project' => $project, 'gitRepository' => $gitRepository])
            ->withQuery($query);

        return $operation->noContent();
    }
}
