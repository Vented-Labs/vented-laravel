<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ZoneEmailSyncSummaryData
{
    public function __construct(
        public bool $configured,
        public ?string $environment_name,
        public ?string $setup_url,
        public ?string $show_url,
        public ?StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            configured: (bool) $data['configured'],
            environment_name: $data['environment_name'] === null ? null : (string) $data['environment_name'],
            setup_url: $data['setup_url'] === null ? null : (string) $data['setup_url'],
            show_url: $data['show_url'] === null ? null : (string) $data['show_url'],
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['configured'] = $this->configured;
        $data['environment_name'] = $this->environment_name === null ? null : $this->environment_name;
        $data['setup_url'] = $this->setup_url === null ? null : $this->setup_url;
        $data['show_url'] = $this->show_url === null ? null : $this->show_url;
        $data['status'] = $this->status === null ? null : $this->status->toArray();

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
