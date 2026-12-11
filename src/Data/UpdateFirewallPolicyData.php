<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\FirewallLevel;
use Vented\Enums\FirewallMode;
use Vented\OptionalValue;

final readonly class UpdateFirewallPolicyData
{
    /**
     * @param  list<string>|OptionalValue  $allow_cidrs
     * @param  list<string>|OptionalValue  $deny_cidrs
     * @param  list<string>|OptionalValue  $rules
     */
    public function __construct(
        public array|OptionalValue $allow_cidrs = OptionalValue::Missing,
        public array|OptionalValue $deny_cidrs = OptionalValue::Missing,
        public bool|OptionalValue $ip_filter = OptionalValue::Missing,
        public FirewallLevel|OptionalValue $level = OptionalValue::Missing,
        public FirewallMode|OptionalValue $mode = OptionalValue::Missing,
        public FirewallMode|OptionalValue $php = OptionalValue::Missing,
        public array|OptionalValue $rules = OptionalValue::Missing,
        public string|OptionalValue $ruleset = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_key_exists('allow_cidrs', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])) : OptionalValue::Missing,
            deny_cidrs: array_key_exists('deny_cidrs', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['deny_cidrs'])) : OptionalValue::Missing,
            ip_filter: array_key_exists('ip_filter', $data) ? (bool) $data['ip_filter'] : OptionalValue::Missing,
            level: array_key_exists('level', $data) ? FirewallLevel::from((string) $data['level']) : OptionalValue::Missing,
            mode: array_key_exists('mode', $data) ? FirewallMode::from((string) $data['mode']) : OptionalValue::Missing,
            php: array_key_exists('php', $data) ? FirewallMode::from((string) $data['php']) : OptionalValue::Missing,
            rules: array_key_exists('rules', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['rules'])) : OptionalValue::Missing,
            ruleset: array_key_exists('ruleset', $data) ? (string) $data['ruleset'] : OptionalValue::Missing,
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
        if ($this->deny_cidrs !== OptionalValue::Missing) {
            $data['deny_cidrs'] = $this->deny_cidrs;
        }
        if ($this->ip_filter !== OptionalValue::Missing) {
            $data['ip_filter'] = $this->ip_filter;
        }
        if ($this->level !== OptionalValue::Missing) {
            $data['level'] = $this->level->value;
        }
        if ($this->mode !== OptionalValue::Missing) {
            $data['mode'] = $this->mode->value;
        }
        if ($this->php !== OptionalValue::Missing) {
            $data['php'] = $this->php->value;
        }
        if ($this->rules !== OptionalValue::Missing) {
            $data['rules'] = $this->rules;
        }
        if ($this->ruleset !== OptionalValue::Missing) {
            $data['ruleset'] = $this->ruleset;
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
