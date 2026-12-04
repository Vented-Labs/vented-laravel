<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsSubdomainData
{
    public function __construct(
        public StatusData $availability,
        public string $domain,
        public string $label,
        public string $parent,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            availability: StatusData::fromArray(self::objectValue($data['availability'])),
            domain: (string) $data['domain'],
            label: (string) $data['label'],
            parent: (string) $data['parent'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['availability'] = $this->availability->toArray();
        $data['domain'] = $this->domain;
        $data['label'] = $this->label;
        $data['parent'] = $this->parent;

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
