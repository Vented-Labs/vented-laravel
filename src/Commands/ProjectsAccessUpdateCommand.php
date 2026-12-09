<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAccessUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:access:update {project : project path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Update access';

    protected function operationId(): string
    {
        return 'projects.access.update';
    }
}
