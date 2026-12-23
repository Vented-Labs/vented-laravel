<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateAccountSettingsData
{
    public function __construct(
        public string|OptionalValue $email = OptionalValue::Missing,
        public string|OptionalValue $name = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: array_key_exists('email', $data) ? (string) $data['email'] : OptionalValue::Missing,
            name: array_key_exists('name', $data) ? (string) $data['name'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->email !== OptionalValue::Missing) {
            $data['email'] = $this->email;
        }
        if ($this->name !== OptionalValue::Missing) {
            $data['name'] = $this->name;
        }

        return $data;
    }
}
