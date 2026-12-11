<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsLocationMovesPreflightCommand extends GeneratedCommand
{
    protected $signature = 'vented:location-move-preflight:list {project : project path parameter} {environment : environment path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Preflight an environment region move';

    protected function operationId(): string
    {
        return 'projects.location-moves.preflight';
    }
}
