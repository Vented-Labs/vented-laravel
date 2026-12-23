<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsPrivateNetworkDestroyCommand extends GeneratedCommand
{
    protected $signature = 'vented:private-network:delete {project : project path parameter} {environment : environment path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response} {--force : Skip destructive operation confirmation}';

    protected $description = 'Disconnect private network';

    protected function operationId(): string
    {
        return 'projects.private-network.destroy';
    }
}
