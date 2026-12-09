<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AccessMethod;

final readonly class AccessSignInData
{
    public function __construct(
        public ?string $address,
        public string $created_at,
        public ?string $email,
        public string $host,
        public string $id,
        public AccessMethod $method,
        public ?UserRef $user,
        public ?string $user_agent,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            address: $data['address'] === null ? null : (string) $data['address'],
            created_at: (string) $data['created_at'],
            email: $data['email'] === null ? null : (string) $data['email'],
            host: (string) $data['host'],
            id: (string) $data['id'],
            method: AccessMethod::from((string) $data['method']),
            user: $data['user'] === null ? null : UserRef::fromArray(self::objectValue($data['user'])),
            user_agent: $data['user_agent'] === null ? null : (string) $data['user_agent'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['address'] = $this->address === null ? null : $this->address;
        $data['created_at'] = $this->created_at;
        $data['email'] = $this->email === null ? null : $this->email;
        $data['host'] = $this->host;
        $data['id'] = $this->id;
        $data['method'] = $this->method->value;
        $data['user'] = $this->user === null ? null : $this->user->toArray();
        $data['user_agent'] = $this->user_agent === null ? null : $this->user_agent;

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
