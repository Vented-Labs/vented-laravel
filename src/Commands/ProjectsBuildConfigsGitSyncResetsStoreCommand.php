<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBuildConfigsGitSyncResetsStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:build-config-git-sync-resets:create {project : project path parameter} {environment : environment path parameter} {buildConfig : buildConfig path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Reset the server to the repository';

    protected function operationId(): string
    {
        return 'projects.build-configs.git-sync.resets.store';
    }
}
