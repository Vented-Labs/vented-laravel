<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateErrorPageKindsData
{
    public function __construct(
        public UpdateErrorPageData|OptionalValue $access_denied = OptionalValue::Missing,
        public UpdateErrorPageData|OptionalValue $not_found = OptionalValue::Missing,
        public UpdateErrorPageData|OptionalValue $server_error = OptionalValue::Missing,
        public UpdateErrorPageData|OptionalValue $timeout = OptionalValue::Missing,
        public UpdateErrorPageData|OptionalValue $unavailable = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            access_denied: array_key_exists('access_denied', $data) ? UpdateErrorPageData::fromArray(self::objectValue($data['access_denied'])) : OptionalValue::Missing,
            not_found: array_key_exists('not_found', $data) ? UpdateErrorPageData::fromArray(self::objectValue($data['not_found'])) : OptionalValue::Missing,
            server_error: array_key_exists('server_error', $data) ? UpdateErrorPageData::fromArray(self::objectValue($data['server_error'])) : OptionalValue::Missing,
            timeout: array_key_exists('timeout', $data) ? UpdateErrorPageData::fromArray(self::objectValue($data['timeout'])) : OptionalValue::Missing,
            unavailable: array_key_exists('unavailable', $data) ? UpdateErrorPageData::fromArray(self::objectValue($data['unavailable'])) : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->access_denied !== OptionalValue::Missing) {
            $data['access_denied'] = $this->access_denied->toArray();
        }
        if ($this->not_found !== OptionalValue::Missing) {
            $data['not_found'] = $this->not_found->toArray();
        }
        if ($this->server_error !== OptionalValue::Missing) {
            $data['server_error'] = $this->server_error->toArray();
        }
        if ($this->timeout !== OptionalValue::Missing) {
            $data['timeout'] = $this->timeout->toArray();
        }
        if ($this->unavailable !== OptionalValue::Missing) {
            $data['unavailable'] = $this->unavailable->toArray();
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
}
