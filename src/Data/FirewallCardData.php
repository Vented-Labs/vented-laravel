<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallCardData
{
    /**
     * @param  list<string>  $allow_cidrs
     * @param  list<string>  $deny_cidrs
     */
    public function __construct(
        public array $allow_cidrs,
        public bool $can_update,
        public FirewallPolicyData $default,
        public array $deny_cidrs,
        public FirewallFormOptions $form_options,
        public FirewallTargetData $target,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])),
            can_update: (bool) $data['can_update'],
            default: FirewallPolicyData::fromArray(self::objectValue($data['default'])),
            deny_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['deny_cidrs'])),
            form_options: FirewallFormOptions::fromArray(self::objectValue($data['form_options'])),
            target: FirewallTargetData::fromArray(self::objectValue($data['target'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['allow_cidrs'] = $this->allow_cidrs;
        $data['can_update'] = $this->can_update;
        $data['default'] = $this->default->toArray();
        $data['deny_cidrs'] = $this->deny_cidrs;
        $data['form_options'] = $this->form_options->toArray();
        $data['target'] = $this->target->toArray();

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
