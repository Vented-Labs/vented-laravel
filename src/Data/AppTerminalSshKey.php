<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppTerminalSshKey
{
    public function __construct(
        public ?string $fingerprint,
        public string $name,
        public StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fingerprint: $data['fingerprint'] === null ? null : (string) $data['fingerprint'],
            name: (string) $data['name'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['fingerprint'] = $this->fingerprint === null ? null : $this->fingerprint;
        $data['name'] = $this->name;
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
}
