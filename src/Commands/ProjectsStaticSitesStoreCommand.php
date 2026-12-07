<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsStaticSitesStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:static-sites:create {project : project path parameter} {environment : environment path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Create a static site';

    protected function operationId(): string
    {
        return 'projects.static-sites.store';
    }
}
