<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsSecurityShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:security:show {project : project path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show project security';

    protected function operationId(): string
    {
        return 'projects.security.show';
    }
}
