<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBlockStoragesEraseCommand extends GeneratedCommand
{
    protected $signature = 'vented:block-storages:erase {project : project path parameter} {environment : environment path parameter} {storage : storage path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Erase a block storage volume';

    protected function operationId(): string
    {
        return 'projects.block-storages.erase';
    }
}
