<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitSyncWarningData
{
    public function __construct(
        public string $code,
        public string $message,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) $data['code'],
            message: (string) $data['message'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['code'] = $this->code;
        $data['message'] = $this->message;

        return $data;
    }
}
