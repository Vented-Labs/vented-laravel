<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ResourceUsageData
{
    /**
     * @param  list<ServiceMeterUsageData>  $services
     * @param  list<TransferBreakdownItemData>  $transfer_breakdown
     */
    public function __construct(
        public ResourceUsageMetricData $capacity,
        public ResourceUsageMetricData $cpu,
        public ResourceUsageMetricData $disk,
        public ResourceUsageMetricData $memory,
        public ?RequestsUsageData $requests,
        public string $sampled_at,
        public array $services,
        public string $source,
        public ResourceUsageMetricData $transfer,
        public array $transfer_breakdown,
        public ?int $transfer_bytes,
        public ResourceUsageMetricData $tunnels,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            capacity: ResourceUsageMetricData::fromArray(self::objectValue($data['capacity'])),
            cpu: ResourceUsageMetricData::fromArray(self::objectValue($data['cpu'])),
            disk: ResourceUsageMetricData::fromArray(self::objectValue($data['disk'])),
            memory: ResourceUsageMetricData::fromArray(self::objectValue($data['memory'])),
            requests: $data['requests'] === null ? null : RequestsUsageData::fromArray(self::objectValue($data['requests'])),
            sampled_at: (string) $data['sampled_at'],
            services: array_map(static fn (mixed $value): ServiceMeterUsageData => ServiceMeterUsageData::fromArray(self::objectValue($value)), self::listValue($data['services'])),
            source: (string) $data['source'],
            transfer: ResourceUsageMetricData::fromArray(self::objectValue($data['transfer'])),
            transfer_breakdown: array_map(static fn (mixed $value): TransferBreakdownItemData => TransferBreakdownItemData::fromArray(self::objectValue($value)), self::listValue($data['transfer_breakdown'])),
            transfer_bytes: $data['transfer_bytes'] === null ? null : (int) $data['transfer_bytes'],
            tunnels: ResourceUsageMetricData::fromArray(self::objectValue($data['tunnels'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['capacity'] = $this->capacity->toArray();
        $data['cpu'] = $this->cpu->toArray();
        $data['disk'] = $this->disk->toArray();
        $data['memory'] = $this->memory->toArray();
        $data['requests'] = $this->requests === null ? null : $this->requests->toArray();
        $data['sampled_at'] = $this->sampled_at;
        $data['services'] = array_map(static fn (ServiceMeterUsageData $value) => $value->toArray(), $this->services);
        $data['source'] = $this->source;
        $data['transfer'] = $this->transfer->toArray();
        $data['transfer_breakdown'] = array_map(static fn (TransferBreakdownItemData $value) => $value->toArray(), $this->transfer_breakdown);
        $data['transfer_bytes'] = $this->transfer_bytes === null ? null : $this->transfer_bytes;
        $data['tunnels'] = $this->tunnels->toArray();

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
