<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class TicketsCreateMetaFormOptions
{
    /**
     * @param  list<FormOption>  $priorities
     * @param  list<NamedOption>  $projects
     * @param  list<FormOption>  $ticket_types
     */
    public function __construct(
        public array $priorities,
        public array $projects,
        public array $ticket_types,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            priorities: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['priorities'])),
            projects: array_map(static fn (mixed $value): NamedOption => NamedOption::fromArray(self::objectValue($value)), self::listValue($data['projects'])),
            ticket_types: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['ticket_types'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['priorities'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->priorities);
        $data['projects'] = array_map(static fn (NamedOption $value) => $value->toArray(), $this->projects);
        $data['ticket_types'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->ticket_types);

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
