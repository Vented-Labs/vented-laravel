<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ServiceBackupsMeta
{
    /**
     * @param  list<ServiceBackupData>|null  $restore_points
     */
    public function __construct(
        public bool $can_restore,
        public bool $keeps_backups,
        public ?ServiceBackupPolicy $policy,
        public ?array $restore_points,
        public ServiceBackupsMetaService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_restore: (bool) $data['can_restore'],
            keeps_backups: (bool) $data['keeps_backups'],
            policy: $data['policy'] === null ? null : ServiceBackupPolicy::fromArray(self::objectValue($data['policy'])),
            restore_points: $data['restore_points'] === null ? null : array_map(static fn (mixed $value): ServiceBackupData => ServiceBackupData::fromArray(self::objectValue($value)), self::listValue($data['restore_points'])),
            service: ServiceBackupsMetaService::fromArray(self::objectValue($data['service'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_restore'] = $this->can_restore;
        $data['keeps_backups'] = $this->keeps_backups;
        $data['policy'] = $this->policy === null ? null : $this->policy->toArray();
        $data['restore_points'] = $this->restore_points === null ? null : array_map(static fn (ServiceBackupData $value) => $value->toArray(), $this->restore_points);
        $data['service'] = $this->service->toArray();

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
