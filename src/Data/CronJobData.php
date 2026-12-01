<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\CronJobCommandType;

final readonly class CronJobData
{
    /**
     * @param  list<string>  $arguments
     */
    public function __construct(
        public RuntimeRef $app,
        public array $arguments,
        public string $command,
        public string $command_schema_version,
        public CronJobCommandType $command_type,
        public string $created_at,
        public string $cron_expression,
        public bool $enabled,
        public string $id,
        public string $name,
        public string $timezone,
        public string $updated_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app: RuntimeRef::fromArray(self::objectValue($data['app'])),
            arguments: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['arguments'])),
            command: (string) $data['command'],
            command_schema_version: (string) $data['command_schema_version'],
            command_type: CronJobCommandType::from((string) $data['command_type']),
            created_at: (string) $data['created_at'],
            cron_expression: (string) $data['cron_expression'],
            enabled: (bool) $data['enabled'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            timezone: (string) $data['timezone'],
            updated_at: (string) $data['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app'] = $this->app->toArray();
        $data['arguments'] = $this->arguments;
        $data['command'] = $this->command;
        $data['command_schema_version'] = $this->command_schema_version;
        $data['command_type'] = $this->command_type->value;
        $data['created_at'] = $this->created_at;
        $data['cron_expression'] = $this->cron_expression;
        $data['enabled'] = $this->enabled;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['timezone'] = $this->timezone;
        $data['updated_at'] = $this->updated_at;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function objectValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an object value.');
        }

        /** @var array<string, mixed> $value */
        return $value;
    }

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
