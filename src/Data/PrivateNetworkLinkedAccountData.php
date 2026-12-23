<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkLinkedAccountData
{
    public function __construct(
        public string $account_external_id,
        public string $account_name,
        public string $id,
        public string $provider,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            account_external_id: (string) $data['account_external_id'],
            account_name: (string) $data['account_name'],
            id: (string) $data['id'],
            provider: (string) $data['provider'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['account_external_id'] = $this->account_external_id;
        $data['account_name'] = $this->account_name;
        $data['id'] = $this->id;
        $data['provider'] = $this->provider;

        return $data;
    }
}
