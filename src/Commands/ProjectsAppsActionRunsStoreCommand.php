<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsActionRunsStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:app-action-runs:create {project : project path parameter} {environment : environment path parameter} {app : app path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Run a built-in action';

    protected function operationId(): string
    {
        return 'projects.apps.action-runs.store';
    }
}
