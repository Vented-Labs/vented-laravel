<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class OriginCertificateSummaryData
{
    /**
     * @param  list<string>  $hostnames
     */
    public function __construct(
        public int $attached_bindings_count,
        public int $days_remaining,
        public string $expires_at,
        public bool $expiring_soon,
        public array $hostnames,
        public string $id,
        public string $name,
        public string $rotate_url,
        public string $show_url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            attached_bindings_count: (int) $data['attached_bindings_count'],
            days_remaining: (int) $data['days_remaining'],
            expires_at: (string) $data['expires_at'],
            expiring_soon: (bool) $data['expiring_soon'],
            hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hostnames'])),
            id: (string) $data['id'],
            name: (string) $data['name'],
            rotate_url: (string) $data['rotate_url'],
            show_url: (string) $data['show_url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['attached_bindings_count'] = $this->attached_bindings_count;
        $data['days_remaining'] = $this->days_remaining;
        $data['expires_at'] = $this->expires_at;
        $data['expiring_soon'] = $this->expiring_soon;
        $data['hostnames'] = $this->hostnames;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['rotate_url'] = $this->rotate_url;
        $data['show_url'] = $this->show_url;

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
