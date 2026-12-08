<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDevelopersRepositoriesCommand extends GeneratedCommand
{
    protected $signature = 'vented:developer-repositories:list {project : project path parameter} {environment : environment path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'List the repositories linked to a project';

    protected function operationId(): string
    {
        return 'projects.developers.repositories';
    }
}
