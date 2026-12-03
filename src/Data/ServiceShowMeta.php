<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\CredentialsScope;

final readonly class ServiceShowMeta
{
    /**
     * @param  list<ServiceMeterUsageData>  $usage
     */
    public function __construct(
        public ?ServiceBackupPolicy $backups,
        public bool $can_update,
        public ?CredentialsScope $credentials_scope,
        public string $location_id,
        public ?string $location_name,
        public array $usage,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            backups: $data['backups'] === null ? null : ServiceBackupPolicy::fromArray(self::objectValue($data['backups'])),
            can_update: (bool) $data['can_update'],
            credentials_scope: $data['credentials_scope'] === null ? null : CredentialsScope::from((string) $data['credentials_scope']),
            location_id: (string) $data['location_id'],
            location_name: $data['location_name'] === null ? null : (string) $data['location_name'],
            usage: array_map(static fn (mixed $value): ServiceMeterUsageData => ServiceMeterUsageData::fromArray(self::objectValue($value)), self::listValue($data['usage'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['backups'] = $this->backups === null ? null : $this->backups->toArray();
        $data['can_update'] = $this->can_update;
        $data['credentials_scope'] = $this->credentials_scope === null ? null : $this->credentials_scope->value;
        $data['location_id'] = $this->location_id;
        $data['location_name'] = $this->location_name === null ? null : $this->location_name;
        $data['usage'] = array_map(static fn (ServiceMeterUsageData $value) => $value->toArray(), $this->usage);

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
