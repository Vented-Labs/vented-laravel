<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkShowMeta
{
    /**
     * @param  list<PrivateNetworkAppOptionData>  $apps
     * @param  list<PrivateNetworkLinkedAccountData>  $cloudflare_accounts
     * @param  list<PrivateNetworkProviderOptionData>  $providers
     */
    public function __construct(
        public array $apps,
        public bool $can_update,
        public array $cloudflare_accounts,
        public ?string $org_providers_url,
        public array $providers,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            apps: array_map(static fn (mixed $value): PrivateNetworkAppOptionData => PrivateNetworkAppOptionData::fromArray(self::objectValue($value)), self::listValue($data['apps'])),
            can_update: (bool) $data['can_update'],
            cloudflare_accounts: array_map(static fn (mixed $value): PrivateNetworkLinkedAccountData => PrivateNetworkLinkedAccountData::fromArray(self::objectValue($value)), self::listValue($data['cloudflare_accounts'])),
            org_providers_url: $data['org_providers_url'] === null ? null : (string) $data['org_providers_url'],
            providers: array_map(static fn (mixed $value): PrivateNetworkProviderOptionData => PrivateNetworkProviderOptionData::fromArray(self::objectValue($value)), self::listValue($data['providers'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['apps'] = array_map(static fn (PrivateNetworkAppOptionData $value) => $value->toArray(), $this->apps);
        $data['can_update'] = $this->can_update;
        $data['cloudflare_accounts'] = array_map(static fn (PrivateNetworkLinkedAccountData $value) => $value->toArray(), $this->cloudflare_accounts);
        $data['org_providers_url'] = $this->org_providers_url === null ? null : $this->org_providers_url;
        $data['providers'] = array_map(static fn (PrivateNetworkProviderOptionData $value) => $value->toArray(), $this->providers);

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
