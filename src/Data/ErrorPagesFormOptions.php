<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ErrorPagesFormOptions
{
    /**
     * @param  list<AppErrorOption>  $app_errors
     * @param  list<FormOption>  $kinds
     * @param  list<FormOption>  $modes
     */
    public function __construct(
        public array $app_errors,
        public array $kinds,
        public array $modes,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_errors: array_map(static fn (mixed $value): AppErrorOption => AppErrorOption::fromArray(self::objectValue($value)), self::listValue($data['app_errors'])),
            kinds: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['kinds'])),
            modes: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['modes'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_errors'] = array_map(static fn (AppErrorOption $value) => $value->toArray(), $this->app_errors);
        $data['kinds'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->kinds);
        $data['modes'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->modes);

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
