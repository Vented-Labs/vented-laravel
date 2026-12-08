<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppLogsIndexMeta
{
    /**
     * @param  list<AppLogActivityBucket>  $activity
     * @param  list<AppEventData>  $events
     * @param  list<FormOption>  $windows
     */
    public function __construct(
        public array $activity,
        public string $app_id,
        public string $app_name,
        public bool $available,
        public AppLogCounts $counts,
        public array $events,
        public bool $live_available,
        public int $retention_days,
        public ?string $until,
        public int $window_hours,
        public array $windows,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            activity: array_map(static fn (mixed $value): AppLogActivityBucket => AppLogActivityBucket::fromArray(self::objectValue($value)), self::listValue($data['activity'])),
            app_id: (string) $data['app_id'],
            app_name: (string) $data['app_name'],
            available: (bool) $data['available'],
            counts: AppLogCounts::fromArray(self::objectValue($data['counts'])),
            events: array_map(static fn (mixed $value): AppEventData => AppEventData::fromArray(self::objectValue($value)), self::listValue($data['events'])),
            live_available: (bool) $data['live_available'],
            retention_days: (int) $data['retention_days'],
            until: $data['until'] === null ? null : (string) $data['until'],
            window_hours: (int) $data['window_hours'],
            windows: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['windows'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['activity'] = array_map(static fn (AppLogActivityBucket $value) => $value->toArray(), $this->activity);
        $data['app_id'] = $this->app_id;
        $data['app_name'] = $this->app_name;
        $data['available'] = $this->available;
        $data['counts'] = $this->counts->toArray();
        $data['events'] = array_map(static fn (AppEventData $value) => $value->toArray(), $this->events);
        $data['live_available'] = $this->live_available;
        $data['retention_days'] = $this->retention_days;
        $data['until'] = $this->until === null ? null : $this->until;
        $data['window_hours'] = $this->window_hours;
        $data['windows'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->windows);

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
