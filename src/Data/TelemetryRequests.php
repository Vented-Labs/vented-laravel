<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TelemetryRequests
{
    /**
     * @param  list<TelemetryRequestDomain>  $domains
     * @param  list<TelemetryRequestPoint>  $history
     */
    public function __construct(
        public array $domains,
        public int $errors_last_hour,
        public array $history,
        public int $last_hour,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            domains: array_map(static fn (mixed $value): TelemetryRequestDomain => TelemetryRequestDomain::fromArray(self::objectValue($value)), self::listValue($data['domains'])),
            errors_last_hour: (int) $data['errors_last_hour'],
            history: array_map(static fn (mixed $value): TelemetryRequestPoint => TelemetryRequestPoint::fromArray(self::objectValue($value)), self::listValue($data['history'])),
            last_hour: (int) $data['last_hour'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['domains'] = array_map(static fn (TelemetryRequestDomain $value) => $value->toArray(), $this->domains);
        $data['errors_last_hour'] = $this->errors_last_hour;
        $data['history'] = array_map(static fn (TelemetryRequestPoint $value) => $value->toArray(), $this->history);
        $data['last_hour'] = $this->last_hour;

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
