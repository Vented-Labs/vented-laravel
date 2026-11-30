<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDeploysUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:deploys:cancel {project : project path parameter} {environment : environment path parameter} {deploy : deploy path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Cancel a deploy';

    protected function operationId(): string
    {
        return 'projects.deploys.update';
    }
}
