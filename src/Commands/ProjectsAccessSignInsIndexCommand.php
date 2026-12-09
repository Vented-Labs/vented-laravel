<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAccessSignInsIndexCommand extends GeneratedCommand
{
    protected $signature = 'vented:access-sign-ins:list {project : project path parameter} {accessPolicy : accessPolicy path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'List sign-ins';

    protected function operationId(): string
    {
        return 'projects.access.sign-ins.index';
    }
}
