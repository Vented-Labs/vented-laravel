<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\FirewallTargetType;

final readonly class FirewallRulesetUseData
{
    public function __construct(
        public string $id,
        public string $name,
        public FirewallTargetType $type,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) $data['name'],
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
        $data['name'] = $this->name;
        $data['type'] = $this->type->value;

        return $data;
    }
}
