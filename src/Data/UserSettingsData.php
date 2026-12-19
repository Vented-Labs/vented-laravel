<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class UserSettingsData
{
    public function __construct(
        public string $email,
        public string $id,
        public string $name,
        public ?string $pending_email,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: (string) $data['email'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            pending_email: $data['pending_email'] === null ? null : (string) $data['pending_email'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['email'] = $this->email;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['pending_email'] = $this->pending_email === null ? null : $this->pending_email;

        return $data;
    }
}
