<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class EnvironmentMovePreflightData
{
    /**
     * @param  list<string>  $blockers
     */
    public function __construct(
        public array $blockers,
        public bool $eligible,
        public int $estimated_copy_seconds,
        public int $estimated_cutover_seconds_max,
        public int $estimated_cutover_seconds_min,
        public bool $has_shared_mysql,
        public bool $has_shared_postgresql,
        public bool $has_tunnels,
        public string $id,
        public bool $sleeping,
        public string $source_location_id,
        public ?string $source_location_name,
        public string $target_location_id,
        public ?string $target_location_name,
        public int $total_volume_bytes,
        public int $used_volume_bytes,
        public int $volumes_count,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            blockers: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['blockers'])),
            eligible: (bool) $data['eligible'],
            estimated_copy_seconds: (int) $data['estimated_copy_seconds'],
            estimated_cutover_seconds_max: (int) $data['estimated_cutover_seconds_max'],
            estimated_cutover_seconds_min: (int) $data['estimated_cutover_seconds_min'],
            has_shared_mysql: (bool) $data['has_shared_mysql'],
            has_shared_postgresql: (bool) $data['has_shared_postgresql'],
            has_tunnels: (bool) $data['has_tunnels'],
            id: (string) $data['id'],
            sleeping: (bool) $data['sleeping'],
            source_location_id: (string) $data['source_location_id'],
            source_location_name: $data['source_location_name'] === null ? null : (string) $data['source_location_name'],
            target_location_id: (string) $data['target_location_id'],
            target_location_name: $data['target_location_name'] === null ? null : (string) $data['target_location_name'],
            total_volume_bytes: (int) $data['total_volume_bytes'],
            used_volume_bytes: (int) $data['used_volume_bytes'],
            volumes_count: (int) $data['volumes_count'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['blockers'] = $this->blockers;
        $data['eligible'] = $this->eligible;
        $data['estimated_copy_seconds'] = $this->estimated_copy_seconds;
        $data['estimated_cutover_seconds_max'] = $this->estimated_cutover_seconds_max;
        $data['estimated_cutover_seconds_min'] = $this->estimated_cutover_seconds_min;
        $data['has_shared_mysql'] = $this->has_shared_mysql;
        $data['has_shared_postgresql'] = $this->has_shared_postgresql;
        $data['has_tunnels'] = $this->has_tunnels;
        $data['id'] = $this->id;
        $data['sleeping'] = $this->sleeping;
        $data['source_location_id'] = $this->source_location_id;
        $data['source_location_name'] = $this->source_location_name === null ? null : $this->source_location_name;
        $data['target_location_id'] = $this->target_location_id;
        $data['target_location_name'] = $this->target_location_name === null ? null : $this->target_location_name;
        $data['total_volume_bytes'] = $this->total_volume_bytes;
        $data['used_volume_bytes'] = $this->used_volume_bytes;
        $data['volumes_count'] = $this->volumes_count;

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
