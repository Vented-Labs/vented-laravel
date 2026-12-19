<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ActionRunsMeta
{
    /**
     * @param  list<ActionOfferData>  $actions
     * @param  list<ProcessInstanceData>|null  $processes
     */
    public function __construct(
        public array $actions,
        public string $app_id,
        public ?string $discovery_id,
        public string $name,
        public ?array $processes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            actions: array_map(static fn (mixed $value): ActionOfferData => ActionOfferData::fromArray(self::objectValue($value)), self::listValue($data['actions'])),
            app_id: (string) $data['app_id'],
            discovery_id: $data['discovery_id'] === null ? null : (string) $data['discovery_id'],
            name: (string) $data['name'],
            processes: $data['processes'] === null ? null : array_map(static fn (mixed $value): ProcessInstanceData => ProcessInstanceData::fromArray(self::objectValue($value)), self::listValue($data['processes'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['actions'] = array_map(static fn (ActionOfferData $value) => $value->toArray(), $this->actions);
        $data['app_id'] = $this->app_id;
        $data['discovery_id'] = $this->discovery_id === null ? null : $this->discovery_id;
        $data['name'] = $this->name;
        $data['processes'] = $this->processes === null ? null : array_map(static fn (ProcessInstanceData $value) => $value->toArray(), $this->processes);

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
