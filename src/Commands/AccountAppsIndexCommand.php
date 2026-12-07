<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class AccountAppsIndexCommand extends GeneratedCommand
{
    protected $signature = 'vented:account-apps:list {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'List apps across every project';

    protected function operationId(): string
    {
        return 'account.apps.index';
    }
}
