<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ErrorPagesData
{
    /**
     * @param  list<int>  $replace_app_errors
     */
    public function __construct(
        public string $id,
        public ErrorPageKindsData $pages,
        public array $replace_app_errors,
        public StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            pages: ErrorPageKindsData::fromArray(self::objectValue($data['pages'])),
            replace_app_errors: array_map(static fn (mixed $value): int => (int) $value, self::listValue($data['replace_app_errors'])),
            status: StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['pages'] = $this->pages->toArray();
        $data['replace_app_errors'] = $this->replace_app_errors;
        $data['status'] = $this->status->toArray();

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
