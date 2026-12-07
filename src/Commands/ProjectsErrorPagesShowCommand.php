<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsErrorPagesShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:error-pages:show {project : project path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show error pages';

    protected function operationId(): string
    {
        return 'projects.error-pages.show';
    }
}
