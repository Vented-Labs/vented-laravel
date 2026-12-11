<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsProvider;

final readonly class DnsProviderConnectionRef
{
    /**
     * @param  list<string>  $capabilities
     */
    public function __construct(
        public string $account_name,
        public array $capabilities,
        public string $icon,
        public string $id,
        public DnsProvider $provider,
        public string $provider_label,
        public StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            account_name: (string) $data['account_name'],
            capabilities: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['capabilities'])),
            icon: (string) $data['icon'],
            id: (string) $data['id'],
            provider: DnsProvider::from((string) $data['provider']),
            provider_label: (string) $data['provider_label'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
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
        $data['icon'] = $this->icon;
        $data['id'] = $this->id;
        $data['provider'] = $this->provider->value;
        $data['provider_label'] = $this->provider_label;
        $data['status'] = $this->status->toArray();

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
