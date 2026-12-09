<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AccessFormOptions
{
    /**
     * @param  list<FormOption>  $methods
     * @param  list<FormOption>  $session_lengths
     */
    public function __construct(
        public array $methods,
        public array $session_lengths,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            methods: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['methods'])),
            session_lengths: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['session_lengths'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['methods'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->methods);
        $data['session_lengths'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->session_lengths);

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
