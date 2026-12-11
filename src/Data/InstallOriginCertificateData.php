<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class InstallOriginCertificateData
{
    /**
     * @param  list<string>  $hostnames
     */
    public function __construct(
        public bool $attach_bindings,
        public array $hostnames,
        public ?string $name,
        public int $validity_days,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            attach_bindings: (bool) $data['attach_bindings'],
            hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hostnames'])),
            name: $data['name'] === null ? null : (string) $data['name'],
            validity_days: (int) $data['validity_days'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['attach_bindings'] = $this->attach_bindings;
        $data['hostnames'] = $this->hostnames;
        $data['name'] = $this->name === null ? null : $this->name;
        $data['validity_days'] = $this->validity_days;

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
