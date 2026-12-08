<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallData
{
    /**
     * @param  list<string>  $allow_cidrs
     * @param  list<string>  $deny_cidrs
     * @param  list<FirewallTargetData>  $targets
     */
    public function __construct(
        public array $allow_cidrs,
        public FirewallPolicyData $default,
        public StatusData $default_status,
        public ?StatusData $delivery,
        public array $deny_cidrs,
        public string $id,
        public array $targets,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['allow_cidrs'])),
            default: FirewallPolicyData::fromArray(self::objectValue($data['default'])),
            default_status: StatusData::fromArray(self::objectValue($data['default_status'])),
            delivery: $data['delivery'] === null ? null : StatusData::fromArray(self::objectValue($data['delivery'])),
            deny_cidrs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['deny_cidrs'])),
            id: (string) $data['id'],
            targets: array_map(static fn (mixed $value): FirewallTargetData => FirewallTargetData::fromArray(self::objectValue($value)), self::listValue($data['targets'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['allow_cidrs'] = $this->allow_cidrs;
        $data['default'] = $this->default->toArray();
        $data['default_status'] = $this->default_status->toArray();
        $data['delivery'] = $this->delivery === null ? null : $this->delivery->toArray();
        $data['deny_cidrs'] = $this->deny_cidrs;
        $data['id'] = $this->id;
        $data['targets'] = array_map(static fn (FirewallTargetData $value) => $value->toArray(), $this->targets);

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
