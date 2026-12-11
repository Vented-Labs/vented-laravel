<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesBindingsConflictsCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-binding-conflicts:list {project : project path parameter} {zone : zone path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Check existing DNS records for a binding hostname';

    protected function operationId(): string
    {
        return 'projects.dns.zones.bindings.conflicts';
    }
}
