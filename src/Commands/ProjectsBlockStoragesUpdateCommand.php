<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBlockStoragesUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:block-storages:update {project : project path parameter} {environment : environment path parameter} {storage : storage path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Grow a block storage volume';

    protected function operationId(): string
    {
        return 'projects.block-storages.update';
    }
}
