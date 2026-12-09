<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AccessMethod;
use Vented\OptionalValue;

final readonly class UpdateAccessPolicyData
{
    /**
     * @param  list<string>|OptionalValue  $allow_cidrs
     * @param  list<string>|OptionalValue  $allowed_emails
     * @param  list<string>|OptionalValue  $exempt_paths
     * @param  list<string>|OptionalValue  $hosts_off
     * @param  list<AccessMethod>|OptionalValue  $methods
     */
    public function __construct(
        public array|OptionalValue $allow_cidrs = OptionalValue::Missing,
        public array|OptionalValue $allowed_emails = OptionalValue::Missing,
        public array|OptionalValue $exempt_paths = OptionalValue::Missing,
        public array|OptionalValue $hosts_off = OptionalValue::Missing,
        public array|OptionalValue $methods = OptionalValue::Missing,
        public string|OptionalValue $password = OptionalValue::Missing,
        public bool|OptionalValue $protected = OptionalValue::Missing,
        public int|OptionalValue $session_seconds = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_key_exists('allow_cidrs', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])) : OptionalValue::Missing,
            allowed_emails: array_key_exists('allowed_emails', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allowed_emails'])) : OptionalValue::Missing,
            exempt_paths: array_key_exists('exempt_paths', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['exempt_paths'])) : OptionalValue::Missing,
            hosts_off: array_key_exists('hosts_off', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hosts_off'])) : OptionalValue::Missing,
            methods: array_key_exists('methods', $data) ? array_map(static fn (mixed $value): AccessMethod => AccessMethod::from((string) $value), self::listValue($data['methods'])) : OptionalValue::Missing,
            password: array_key_exists('password', $data) ? (string) $data['password'] : OptionalValue::Missing,
            protected: array_key_exists('protected', $data) ? (bool) $data['protected'] : OptionalValue::Missing,
            session_seconds: array_key_exists('session_seconds', $data) ? (int) $data['session_seconds'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->allow_cidrs !== OptionalValue::Missing) {
            $data['allow_cidrs'] = $this->allow_cidrs;
        }
        if ($this->allowed_emails !== OptionalValue::Missing) {
            $data['allowed_emails'] = $this->allowed_emails;
        }
        if ($this->exempt_paths !== OptionalValue::Missing) {
            $data['exempt_paths'] = $this->exempt_paths;
        }
        if ($this->hosts_off !== OptionalValue::Missing) {
            $data['hosts_off'] = $this->hosts_off;
        }
        if ($this->methods !== OptionalValue::Missing) {
            $data['methods'] = array_map(static fn (AccessMethod $value) => $value->value, $this->methods);
        }
        if ($this->password !== OptionalValue::Missing) {
            $data['password'] = $this->password;
        }
        if ($this->protected !== OptionalValue::Missing) {
            $data['protected'] = $this->protected;
        }
        if ($this->session_seconds !== OptionalValue::Missing) {
            $data['session_seconds'] = $this->session_seconds;
        }

        return $data;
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
