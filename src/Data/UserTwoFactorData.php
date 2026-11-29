<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class UserTwoFactorData
{
    public function __construct(
        public string $id,
        public bool $two_factor_enabled,
        public ?StatusData $two_factor_status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            two_factor_enabled: (bool) $data['two_factor_enabled'],
            two_factor_status: $data['two_factor_status'] === null ? null : StatusData::fromArray(self::objectValue($data['two_factor_status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['two_factor_enabled'] = $this->two_factor_enabled;
        $data['two_factor_status'] = $this->two_factor_status === null ? null : $this->two_factor_status->toArray();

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
