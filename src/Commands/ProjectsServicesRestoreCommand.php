<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsServicesRestoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:services:restore {project : project path parameter} {environment : environment path parameter} {service : service path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Restore a service from a backup';

    protected function operationId(): string
    {
        return 'projects.services.restore';
    }
}
