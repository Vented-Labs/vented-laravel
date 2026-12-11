<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsLocationMovesCancelCommand extends GeneratedCommand
{
    protected $signature = 'vented:location-moves:cancel {project : project path parameter} {environment : environment path parameter} {move : move path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Cancel an environment region move';

    protected function operationId(): string
    {
        return 'projects.location-moves.cancel';
    }
}
