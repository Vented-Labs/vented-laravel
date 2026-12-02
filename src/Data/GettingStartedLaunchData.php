<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GettingStartedLaunchData
{
    /**
     * @param  list<GettingStartedStepData>  $next
     */
    public function __construct(
        public string $app_name,
        public string $app_url,
        public ?string $hostname,
        public array $next,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_name: (string) $data['app_name'],
            app_url: (string) $data['app_url'],
            hostname: $data['hostname'] === null ? null : (string) $data['hostname'],
            next: array_map(static fn (mixed $value): GettingStartedStepData => GettingStartedStepData::fromArray(self::objectValue($value)), self::listValue($data['next'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_name'] = $this->app_name;
        $data['app_url'] = $this->app_url;
        $data['hostname'] = $this->hostname === null ? null : $this->hostname;
        $data['next'] = array_map(static fn (GettingStartedStepData $value) => $value->toArray(), $this->next);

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
