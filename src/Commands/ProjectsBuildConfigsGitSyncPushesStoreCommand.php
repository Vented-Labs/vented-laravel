<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBuildConfigsGitSyncPushesStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:build-config-git-sync-pushes:create {project : project path parameter} {environment : environment path parameter} {buildConfig : buildConfig path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Push server commits';

    protected function operationId(): string
    {
        return 'projects.build-configs.git-sync.pushes.store';
    }
}
