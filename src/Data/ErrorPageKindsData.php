<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ErrorPageKindsData
{
    public function __construct(
        public ErrorPageData $access_denied,
        public ErrorPageData $not_found,
        public ErrorPageData $server_error,
        public ErrorPageData $timeout,
        public ErrorPageData $unavailable,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            access_denied: ErrorPageData::fromArray(self::objectValue($data['access_denied'])),
            not_found: ErrorPageData::fromArray(self::objectValue($data['not_found'])),
            server_error: ErrorPageData::fromArray(self::objectValue($data['server_error'])),
            timeout: ErrorPageData::fromArray(self::objectValue($data['timeout'])),
            unavailable: ErrorPageData::fromArray(self::objectValue($data['unavailable'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['access_denied'] = $this->access_denied->toArray();
        $data['not_found'] = $this->not_found->toArray();
        $data['server_error'] = $this->server_error->toArray();
        $data['timeout'] = $this->timeout->toArray();
        $data['unavailable'] = $this->unavailable->toArray();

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
