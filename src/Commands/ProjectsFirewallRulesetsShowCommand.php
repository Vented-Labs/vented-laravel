<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsFirewallRulesetsShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:firewall-rulesets:show {project : project path parameter} {firewallRuleset : firewallRuleset path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show a firewall ruleset';

    protected function operationId(): string
    {
        return 'projects.firewall.rulesets.show';
    }
}
