<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsActionRunsShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:app-action-runs:show {project : project path parameter} {environment : environment path parameter} {app : app path parameter} {run : run path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show an action run';

    protected function operationId(): string
    {
        return 'projects.apps.action-runs.show';
    }
}
