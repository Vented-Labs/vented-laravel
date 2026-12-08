<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsFirewallRulesetsIndexCommand extends GeneratedCommand
{
    protected $signature = 'vented:firewall-rulesets:list {project : project path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'List firewall rulesets';

    protected function operationId(): string
    {
        return 'projects.firewall.rulesets.index';
    }
}
