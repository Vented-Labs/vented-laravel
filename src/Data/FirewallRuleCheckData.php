<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRuleCheckData
{
    /**
     * @param  list<FirewallRuleProblemData>  $problems
     * @param  list<FirewallRuleData>  $rules
     */
    public function __construct(
        public string $id,
        public bool $ok,
        public array $problems,
        public int $rule_count,
        public array $rules,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            ok: (bool) $data['ok'],
            problems: array_map(static fn (mixed $value): FirewallRuleProblemData => FirewallRuleProblemData::fromArray(self::objectValue($value)), self::listValue($data['problems'])),
            rule_count: (int) $data['rule_count'],
            rules: array_map(static fn (mixed $value): FirewallRuleData => FirewallRuleData::fromArray(self::objectValue($value)), self::listValue($data['rules'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['ok'] = $this->ok;
        $data['problems'] = array_map(static fn (FirewallRuleProblemData $value) => $value->toArray(), $this->problems);
        $data['rule_count'] = $this->rule_count;
        $data['rules'] = array_map(static fn (FirewallRuleData $value) => $value->toArray(), $this->rules);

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
