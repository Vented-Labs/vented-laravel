<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ProjectRegionMoveMeta
{
    public function __construct(
        public ?EnvironmentMoveData $active_move,
        public bool $can_change_location,
        public string $environment_id,
        public string $environment_name,
        public string $environment_slug,
        public string $location_id,
        public ?string $location_name,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            active_move: $data['active_move'] === null ? null : EnvironmentMoveData::fromArray(self::objectValue($data['active_move'])),
            can_change_location: (bool) $data['can_change_location'],
            environment_id: (string) $data['environment_id'],
            environment_name: (string) $data['environment_name'],
            environment_slug: (string) $data['environment_slug'],
            location_id: (string) $data['location_id'],
            location_name: $data['location_name'] === null ? null : (string) $data['location_name'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['active_move'] = $this->active_move === null ? null : $this->active_move->toArray();
        $data['can_change_location'] = $this->can_change_location;
        $data['environment_id'] = $this->environment_id;
        $data['environment_name'] = $this->environment_name;
        $data['environment_slug'] = $this->environment_slug;
        $data['location_id'] = $this->location_id;
        $data['location_name'] = $this->location_name === null ? null : $this->location_name;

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
