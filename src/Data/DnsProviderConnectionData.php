<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsProvider;

final readonly class DnsProviderConnectionData
{
    /**
     * @param  list<string>  $capabilities
     * @param  list<string>  $project_ids
     */
    public function __construct(
        public string $account_name,
        public array $capabilities,
        public ?string $connected_by,
        public ?string $credential_expires_at,
        public string $icon,
        public string $id,
        public ?string $last_error,
        public ?string $last_verified_at,
        public array $project_ids,
        public DnsProvider $provider,
        public string $provider_label,
        public StatusData $status,
        public int $zones_count,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            account_name: (string) $data['account_name'],
            capabilities: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['capabilities'])),
            connected_by: $data['connected_by'] === null ? null : (string) $data['connected_by'],
            credential_expires_at: $data['credential_expires_at'] === null ? null : (string) $data['credential_expires_at'],
            icon: (string) $data['icon'],
            id: (string) $data['id'],
            last_error: $data['last_error'] === null ? null : (string) $data['last_error'],
            last_verified_at: $data['last_verified_at'] === null ? null : (string) $data['last_verified_at'],
            project_ids: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['project_ids'])),
            provider: DnsProvider::from((string) $data['provider']),
            provider_label: (string) $data['provider_label'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            zones_count: (int) $data['zones_count'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['account_name'] = $this->account_name;
        $data['capabilities'] = $this->capabilities;
        $data['connected_by'] = $this->connected_by === null ? null : $this->connected_by;
        $data['credential_expires_at'] = $this->credential_expires_at === null ? null : $this->credential_expires_at;
        $data['icon'] = $this->icon;
        $data['id'] = $this->id;
        $data['last_error'] = $this->last_error === null ? null : $this->last_error;
        $data['last_verified_at'] = $this->last_verified_at === null ? null : $this->last_verified_at;
        $data['project_ids'] = $this->project_ids;
        $data['provider'] = $this->provider->value;
        $data['provider_label'] = $this->provider_label;
        $data['status'] = $this->status->toArray();
        $data['zones_count'] = $this->zones_count;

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
