<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsFirewallRuleChecksStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:firewall-rule-checks:create {project : project path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Check firewall rules';

    protected function operationId(): string
    {
        return 'projects.firewall.rule-checks.store';
    }
}
