<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AccountOverviewMetaSecurity
{
    public function __construct(
        public int $passkey_count,
        public ?StatusData $status,
        public int $totp_count,
        public int $trusted_device_count,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            passkey_count: (int) $data['passkey_count'],
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
            totp_count: (int) $data['totp_count'],
            trusted_device_count: (int) $data['trusted_device_count'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['passkey_count'] = $this->passkey_count;
        $data['status'] = $this->status === null ? null : $this->status->toArray();
        $data['totp_count'] = $this->totp_count;
        $data['trusted_device_count'] = $this->trusted_device_count;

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
}
