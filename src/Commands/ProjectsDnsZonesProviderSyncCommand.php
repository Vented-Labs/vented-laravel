<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesProviderSyncCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-provider:sync {project : project path parameter} {zone : zone path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Sync required DNS records to the linked provider';

    protected function operationId(): string
    {
        return 'projects.dns.zones.provider.sync';
    }
}
