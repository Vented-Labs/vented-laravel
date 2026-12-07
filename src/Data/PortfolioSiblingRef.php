<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PortfolioSiblingRef
{
    public function __construct(
        public PortfolioEnvironmentRef $environment,
        public string $id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            environment: PortfolioEnvironmentRef::fromArray(self::objectValue($data['environment'])),
            id: (string) $data['id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['environment'] = $this->environment->toArray();
        $data['id'] = $this->id;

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
