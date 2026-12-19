<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateFileUploadData
{
    public function __construct(
        public string $status,
        public string|null|OptionalValue $if_match = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            status: (string) $data['status'],
            if_match: array_key_exists('if_match', $data) ? $data['if_match'] === null ? null : (string) $data['if_match'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['status'] = $this->status;
        if ($this->if_match !== OptionalValue::Missing) {
            $data['if_match'] = $this->if_match === null ? null : $this->if_match;
        }

        return $data;
    }
}
