<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppsIndexMeta
{
    public function __construct(
        public bool $can_update,
        public ?ResourceUsageMetricData $capacity,
        public ?ProjectDiskData $disk,
        public AppsIndexMetaFormOptions $form_options,
        public string $location_id,
        public ?string $location_name,
        public ?WorkerSourceData $worker_source,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update: (bool) $data['can_update'],
            capacity: $data['capacity'] === null ? null : ResourceUsageMetricData::fromArray(self::objectValue($data['capacity'])),
            disk: $data['disk'] === null ? null : ProjectDiskData::fromArray(self::objectValue($data['disk'])),
            form_options: AppsIndexMetaFormOptions::fromArray(self::objectValue($data['form_options'])),
            location_id: (string) $data['location_id'],
            location_name: $data['location_name'] === null ? null : (string) $data['location_name'],
            worker_source: $data['worker_source'] === null ? null : WorkerSourceData::fromArray(self::objectValue($data['worker_source'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update'] = $this->can_update;
        $data['capacity'] = $this->capacity === null ? null : $this->capacity->toArray();
        $data['disk'] = $this->disk === null ? null : $this->disk->toArray();
        $data['form_options'] = $this->form_options->toArray();
        $data['location_id'] = $this->location_id;
        $data['location_name'] = $this->location_name === null ? null : $this->location_name;
        $data['worker_source'] = $this->worker_source === null ? null : $this->worker_source->toArray();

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
