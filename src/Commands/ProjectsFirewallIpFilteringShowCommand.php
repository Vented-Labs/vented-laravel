<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsFirewallIpFilteringShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:firewall-ip-filtering:show {project : project path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show IP Filtering';

    protected function operationId(): string
    {
        return 'projects.firewall.ip-filtering.show';
    }
}
