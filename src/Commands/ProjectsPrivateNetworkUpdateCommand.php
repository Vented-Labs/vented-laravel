<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsPrivateNetworkUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:private-network:update {project : project path parameter} {environment : environment path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Configure private network ingress and egress';

    protected function operationId(): string
    {
        return 'projects.private-network.update';
    }
}
