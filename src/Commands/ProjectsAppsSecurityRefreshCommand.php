<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsSecurityRefreshCommand extends GeneratedCommand
{
    protected $signature = 'vented:app-security:refresh {project : project path parameter} {environment : environment path parameter} {app : app path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Refresh app dependency index';

    protected function operationId(): string
    {
        return 'projects.apps.security.refresh';
    }
}
