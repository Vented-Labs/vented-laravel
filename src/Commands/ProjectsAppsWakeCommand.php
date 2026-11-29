<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsWakeCommand extends GeneratedCommand
{
    protected $signature = 'vented:apps:wake {project : project path parameter} {environment : environment path parameter} {app : app path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Wake an app\'s environment';

    protected function operationId(): string
    {
        return 'projects.apps.wake';
    }
}
