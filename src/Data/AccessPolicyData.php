<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AccessMethod;

final readonly class AccessPolicyData
{
    /**
     * @param  list<string>  $allow_cidrs
     * @param  list<string>  $allowed_emails
     * @param  list<string>  $exempt_paths
     * @param  list<string>  $hosts_off
     * @param  list<AccessMethod>  $methods
     * @param  list<string>  $unprotected_hostnames
     */
    public function __construct(
        public array $allow_cidrs,
        public array $allowed_emails,
        public array $exempt_paths,
        public bool $has_password,
        public array $hosts_off,
        public string $id,
        public array $methods,
        public bool $protected,
        public int $session_seconds,
        public array $unprotected_hostnames,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])),
            allowed_emails: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allowed_emails'])),
            exempt_paths: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['exempt_paths'])),
            has_password: (bool) $data['has_password'],
            hosts_off: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hosts_off'])),
            id: (string) $data['id'],
            methods: array_map(static fn (mixed $value): AccessMethod => AccessMethod::from((string) $value), self::listValue($data['methods'])),
            protected: (bool) $data['protected'],
            session_seconds: (int) $data['session_seconds'],
            unprotected_hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['unprotected_hostnames'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['allow_cidrs'] = $this->allow_cidrs;
        $data['allowed_emails'] = $this->allowed_emails;
        $data['exempt_paths'] = $this->exempt_paths;
        $data['has_password'] = $this->has_password;
        $data['hosts_off'] = $this->hosts_off;
        $data['id'] = $this->id;
        $data['methods'] = array_map(static fn (AccessMethod $value) => $value->value, $this->methods);
        $data['protected'] = $this->protected;
        $data['session_seconds'] = $this->session_seconds;
        $data['unprotected_hostnames'] = $this->unprotected_hostnames;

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
