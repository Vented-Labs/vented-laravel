<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\FirewallLevel;
use Vented\Enums\FirewallMode;

final readonly class FirewallPolicyData
{
    /**
     * @param  list<string>  $allow_cidrs
     * @param  list<string>  $deny_cidrs
     * @param  list<string>  $rules
     */
    public function __construct(
        public array $allow_cidrs,
        public array $deny_cidrs,
        public bool $ip_filter,
        public FirewallLevel $level,
        public FirewallMode $mode,
        public FirewallMode $php,
        public array $rules,
        public string $ruleset,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])),
            deny_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['deny_cidrs'])),
            ip_filter: (bool) $data['ip_filter'],
            level: FirewallLevel::from((string) $data['level']),
            mode: FirewallMode::from((string) $data['mode']),
            php: FirewallMode::from((string) $data['php']),
            rules: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['rules'])),
            ruleset: (string) $data['ruleset'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['allow_cidrs'] = $this->allow_cidrs;
        $data['deny_cidrs'] = $this->deny_cidrs;
        $data['ip_filter'] = $this->ip_filter;
        $data['level'] = $this->level->value;
        $data['mode'] = $this->mode->value;
        $data['php'] = $this->php->value;
        $data['rules'] = $this->rules;
        $data['ruleset'] = $this->ruleset;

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
