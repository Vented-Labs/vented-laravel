<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\BuildPreset;

final readonly class GitFrameworkDetectionData
{
    /**
     * @param  array<string, mixed>  $suggestions
     */
    public function __construct(
        public string $id,
        public ?BuildPreset $preset,
        public array $suggestions,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            preset: $data['preset'] === null ? null : BuildPreset::from((string) $data['preset']),
            suggestions: self::objectValue($data['suggestions']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['preset'] = $this->preset === null ? null : $this->preset->value;
        $data['suggestions'] = $this->suggestions;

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
