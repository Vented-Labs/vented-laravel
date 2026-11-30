<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsGitRepositoriesHostKeyTrustCommand extends GeneratedCommand
{
    protected $signature = 'vented:git-repository-host-key:trust {project : project path parameter} {gitRepository : gitRepository path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Trust a repository\'s new SSH host key';

    protected function operationId(): string
    {
        return 'projects.git-repositories.host-key.trust';
    }
}
