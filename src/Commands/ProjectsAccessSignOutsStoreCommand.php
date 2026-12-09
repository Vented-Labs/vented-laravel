<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAccessSignOutsStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:access-sign-outs:create {project : project path parameter} {accessPolicy : accessPolicy path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Sign everyone out';

    protected function operationId(): string
    {
        return 'projects.access.sign-outs.store';
    }
}
