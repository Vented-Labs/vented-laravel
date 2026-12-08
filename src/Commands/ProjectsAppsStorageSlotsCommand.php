<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsStorageSlotsCommand extends GeneratedCommand
{
    protected $signature = 'vented:app-storage-slots:list {project : project path parameter} {environment : environment path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Evaluate storage slots for a draft configuration';

    protected function operationId(): string
    {
        return 'projects.apps.storage-slots';
    }
}
