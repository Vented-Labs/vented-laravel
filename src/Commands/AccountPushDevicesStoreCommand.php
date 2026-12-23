<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class AccountPushDevicesStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:push-devices:create {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Register a mobile device for push notifications';

    protected function operationId(): string
    {
        return 'account.push-devices.store';
    }
}
