<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TrafficPathPanelsData
{
    /**
     * @param  list<TrafficPathData>  $by_bytes
     * @param  list<TrafficPathData>  $by_errors
     * @param  list<TrafficPathData>  $by_latency
     * @param  list<TrafficPathData>  $by_requests
     */
    public function __construct(
        public array $by_bytes,
        public array $by_errors,
        public array $by_latency,
        public array $by_requests,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            by_bytes: array_map(static fn (mixed $value): TrafficPathData => TrafficPathData::fromArray(self::objectValue($value)), self::listValue($data['by_bytes'])),
            by_errors: array_map(static fn (mixed $value): TrafficPathData => TrafficPathData::fromArray(self::objectValue($value)), self::listValue($data['by_errors'])),
            by_latency: array_map(static fn (mixed $value): TrafficPathData => TrafficPathData::fromArray(self::objectValue($value)), self::listValue($data['by_latency'])),
            by_requests: array_map(static fn (mixed $value): TrafficPathData => TrafficPathData::fromArray(self::objectValue($value)), self::listValue($data['by_requests'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['by_bytes'] = array_map(static fn (TrafficPathData $value) => $value->toArray(), $this->by_bytes);
        $data['by_errors'] = array_map(static fn (TrafficPathData $value) => $value->toArray(), $this->by_errors);
        $data['by_latency'] = array_map(static fn (TrafficPathData $value) => $value->toArray(), $this->by_latency);
        $data['by_requests'] = array_map(static fn (TrafficPathData $value) => $value->toArray(), $this->by_requests);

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
