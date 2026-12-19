<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsTrafficShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:traffic:show {project : project path parameter} {environment : environment path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show environment traffic';

    protected function operationId(): string
    {
        return 'projects.traffic.show';
    }
}
