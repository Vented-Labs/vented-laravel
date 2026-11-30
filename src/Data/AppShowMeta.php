<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppShowMeta
{
    public function __construct(
        public ?string $asleep_since,
        public bool $can_update,
        public string $location_id,
        public ?string $location_name,
        public Monitoring $monitoring,
        public bool $waiting_for_code,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            asleep_since: $data['asleep_since'] === null ? null : (string) $data['asleep_since'],
            can_update: (bool) $data['can_update'],
            location_id: (string) $data['location_id'],
            location_name: $data['location_name'] === null ? null : (string) $data['location_name'],
            monitoring: Monitoring::fromArray(self::objectValue($data['monitoring'])),
            waiting_for_code: (bool) $data['waiting_for_code'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['asleep_since'] = $this->asleep_since === null ? null : $this->asleep_since;
        $data['can_update'] = $this->can_update;
        $data['location_id'] = $this->location_id;
        $data['location_name'] = $this->location_name === null ? null : $this->location_name;
        $data['monitoring'] = $this->monitoring->toArray();
        $data['waiting_for_code'] = $this->waiting_for_code;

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
