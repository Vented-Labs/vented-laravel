<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateFirewallData
{
    /**
     * @param  list<string>|OptionalValue  $allow_cidrs
     * @param  list<string>|OptionalValue  $deny_cidrs
     * @param  list<UpdateFirewallTargetData>|OptionalValue  $targets
     */
    public function __construct(
        public array|OptionalValue $allow_cidrs = OptionalValue::Missing,
        public UpdateFirewallPolicyData|OptionalValue $default = OptionalValue::Missing,
        public array|OptionalValue $deny_cidrs = OptionalValue::Missing,
        public array|OptionalValue $targets = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_key_exists('allow_cidrs', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])) : OptionalValue::Missing,
            default: array_key_exists('default', $data) ? UpdateFirewallPolicyData::fromArray(self::objectValue($data['default'])) : OptionalValue::Missing,
            deny_cidrs: array_key_exists('deny_cidrs', $data) ? array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['deny_cidrs'])) : OptionalValue::Missing,
            targets: array_key_exists('targets', $data) ? array_map(static fn (mixed $value): UpdateFirewallTargetData => UpdateFirewallTargetData::fromArray(self::objectValue($value)), self::listValue($data['targets'])) : OptionalValue::Missing,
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
        if ($this->default !== OptionalValue::Missing) {
            $data['default'] = $this->default->toArray();
        }
        if ($this->deny_cidrs !== OptionalValue::Missing) {
            $data['deny_cidrs'] = $this->deny_cidrs;
        }
        if ($this->targets !== OptionalValue::Missing) {
            $data['targets'] = array_map(static fn (UpdateFirewallTargetData $value) => $value->toArray(), $this->targets);
        }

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
