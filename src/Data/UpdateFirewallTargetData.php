<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\FirewallTargetType;

final readonly class UpdateFirewallTargetData
{
    public function __construct(
        public string $id,
        public ?UpdateFirewallPolicyData $policy,
        public FirewallTargetType $type,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            policy: $data['policy'] === null ? null : UpdateFirewallPolicyData::fromArray(self::objectValue($data['policy'])),
            type: FirewallTargetType::from((string) $data['type']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['policy'] = $this->policy === null ? null : $this->policy->toArray();
        $data['type'] = $this->type->value;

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
