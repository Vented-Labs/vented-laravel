<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateErrorPagesData
{
    /**
     * @param  list<int>|OptionalValue  $replace_app_errors
     */
    public function __construct(
        public UpdateErrorPageKindsData|OptionalValue $pages = OptionalValue::Missing,
        public array|OptionalValue $replace_app_errors = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            pages: array_key_exists('pages', $data) ? UpdateErrorPageKindsData::fromArray(self::objectValue($data['pages'])) : OptionalValue::Missing,
            replace_app_errors: array_key_exists('replace_app_errors', $data) ? array_map(static fn (mixed $value): int => (int) $value, self::listValue($data['replace_app_errors'])) : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->pages !== OptionalValue::Missing) {
            $data['pages'] = $this->pages->toArray();
        }
        if ($this->replace_app_errors !== OptionalValue::Missing) {
            $data['replace_app_errors'] = $this->replace_app_errors;
        }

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
