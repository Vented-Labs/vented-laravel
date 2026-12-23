<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class AccountPushDevicesDestroyCommand extends GeneratedCommand
{
    protected $signature = 'vented:push-devices:delete {device : device path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response} {--force : Skip destructive operation confirmation}';

    protected $description = 'Unregister a mobile push device';

    protected function operationId(): string
    {
        return 'account.push-devices.destroy';
    }
}
