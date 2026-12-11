<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesProviderPlanCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-provider-plan:list {project : project path parameter} {zone : zone path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Preview DNS provider sync plan';

    protected function operationId(): string
    {
        return 'projects.dns.zones.provider.plan';
    }
}
