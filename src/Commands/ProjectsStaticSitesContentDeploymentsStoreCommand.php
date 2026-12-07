<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsStaticSitesContentDeploymentsStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:static-site-content-deployments:create {project : project path parameter} {environment : environment path parameter} {staticSite : staticSite path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Create a static site deployment';

    protected function operationId(): string
    {
        return 'projects.static-sites.content.deployments.store';
    }
}
