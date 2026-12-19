<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsActionRunsDestroyCommand extends GeneratedCommand
{
    protected $signature = 'vented:app-action-runs:delete {project : project path parameter} {environment : environment path parameter} {app : app path parameter} {run : run path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response} {--force : Skip destructive operation confirmation}';

    protected $description = 'Cancel a queued action';

    protected function operationId(): string
    {
        return 'projects.apps.action-runs.destroy';
    }
}
