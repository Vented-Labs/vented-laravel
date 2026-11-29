<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ResourceTelemetry
{
    public function __construct(
        public TelemetryMetric $cpu,
        public TelemetryMetric $disk,
        public string $health,
        public TelemetryMetric $memory,
        public ?TelemetryNetwork $network,
        public ?TelemetryRequests $requests,
        public string $sampled_at,
        public string $source,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            cpu: TelemetryMetric::fromArray(self::objectValue($data['cpu'])),
            disk: TelemetryMetric::fromArray(self::objectValue($data['disk'])),
            health: (string) $data['health'],
            memory: TelemetryMetric::fromArray(self::objectValue($data['memory'])),
            network: $data['network'] === null ? null : TelemetryNetwork::fromArray(self::objectValue($data['network'])),
            requests: $data['requests'] === null ? null : TelemetryRequests::fromArray(self::objectValue($data['requests'])),
            sampled_at: (string) $data['sampled_at'],
            source: (string) $data['source'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['cpu'] = $this->cpu->toArray();
        $data['disk'] = $this->disk->toArray();
        $data['health'] = $this->health;
        $data['memory'] = $this->memory->toArray();
        $data['network'] = $this->network === null ? null : $this->network->toArray();
        $data['requests'] = $this->requests === null ? null : $this->requests->toArray();
        $data['sampled_at'] = $this->sampled_at;
        $data['source'] = $this->source;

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
