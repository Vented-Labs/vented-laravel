<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesPurgeCacheStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-purge-cache:create {project : project path parameter} {zone : zone path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Purge provider edge cache for a zone';

    protected function operationId(): string
    {
        return 'projects.dns.zones.purge-cache.store';
    }
}
