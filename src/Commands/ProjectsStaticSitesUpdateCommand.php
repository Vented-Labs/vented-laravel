<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsStaticSitesUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:static-sites:update {project : project path parameter} {environment : environment path parameter} {staticSite : staticSite path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Update a static site';

    protected function operationId(): string
    {
        return 'projects.static-sites.update';
    }
}
