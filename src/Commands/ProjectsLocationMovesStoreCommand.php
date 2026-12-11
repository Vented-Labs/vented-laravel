<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsLocationMovesStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:location-moves:create {project : project path parameter} {environment : environment path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Move an environment to another region';

    protected function operationId(): string
    {
        return 'projects.location-moves.store';
    }
}
