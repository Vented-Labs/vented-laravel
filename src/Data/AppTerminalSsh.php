<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppTerminalSsh
{
    /**
     * @param  list<AppTerminalSshHostKey>  $host_keys
     * @param  list<AppTerminalSshKey>|null  $keys
     */
    public function __construct(
        public ?bool $has_keys,
        public string $host,
        public array $host_keys,
        public ?array $keys,
        public int $port,
        public string $username,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            has_keys: $data['has_keys'] === null ? null : (bool) $data['has_keys'],
            host: (string) $data['host'],
            host_keys: array_map(static fn (mixed $value): AppTerminalSshHostKey => AppTerminalSshHostKey::fromArray(self::objectValue($value)), self::listValue($data['host_keys'])),
            keys: $data['keys'] === null ? null : array_map(static fn (mixed $value): AppTerminalSshKey => AppTerminalSshKey::fromArray(self::objectValue($value)), self::listValue($data['keys'])),
            port: (int) $data['port'],
            username: (string) $data['username'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['has_keys'] = $this->has_keys === null ? null : $this->has_keys;
        $data['host'] = $this->host;
        $data['host_keys'] = array_map(static fn (AppTerminalSshHostKey $value) => $value->toArray(), $this->host_keys);
        $data['keys'] = $this->keys === null ? null : array_map(static fn (AppTerminalSshKey $value) => $value->toArray(), $this->keys);
        $data['port'] = $this->port;
        $data['username'] = $this->username;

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
