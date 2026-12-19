<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsFrameworkDetectionShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:framework-detection:show {project : project path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Detect a repository\'s framework';

    protected function operationId(): string
    {
        return 'projects.framework-detection.show';
    }
}
