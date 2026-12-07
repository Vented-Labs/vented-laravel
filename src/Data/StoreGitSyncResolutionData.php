<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StoreGitSyncResolutionData
{
    /**
     * @param  array<string, mixed>  $resolutions
     */
    public function __construct(
        public array $resolutions,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            resolutions: self::objectValue($data['resolutions']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['resolutions'] = $this->resolutions;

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
