<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsPrivateNetworkShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:private-network:show {project : project path parameter} {environment : environment path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show private network configuration and status';

    protected function operationId(): string
    {
        return 'projects.private-network.show';
    }
}
