<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsSecurityRefreshCommand extends GeneratedCommand
{
    protected $signature = 'vented:security:refresh {project : project path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Refresh project dependency index';

    protected function operationId(): string
    {
        return 'projects.security.refresh';
    }
}
