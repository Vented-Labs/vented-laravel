<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppSecurityMeta
{
    /**
     * @param  list<FormOption>  $php_protection_modes
     */
    public function __construct(
        public bool $can_update,
        public bool $can_update_firewall,
        public array $php_protection_modes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update: (bool) $data['can_update'],
            can_update_firewall: (bool) $data['can_update_firewall'],
            php_protection_modes: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['php_protection_modes'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update'] = $this->can_update;
        $data['can_update_firewall'] = $this->can_update_firewall;
        $data['php_protection_modes'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->php_protection_modes);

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
