<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StaticSiteHostnamesData
{
    /**
     * @param  list<string>  $hostnames
     */
    public function __construct(
        public array $hostnames,
        public string $site_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hostnames'])),
            site_id: (string) $data['site_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['hostnames'] = $this->hostnames;
        $data['site_id'] = $this->site_id;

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
