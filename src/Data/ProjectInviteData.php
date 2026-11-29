<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\ProjectRole;

final readonly class ProjectInviteData
{
    public function __construct(
        public string $created_at,
        public string $email,
        public string $expires_at,
        public string $id,
        public ?string $inviter_name,
        public ProjectRole $role,
        public string $role_label,
        public ?StatusData $status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            created_at: (string) $data['created_at'],
            email: (string) $data['email'],
            expires_at: (string) $data['expires_at'],
            id: (string) $data['id'],
            inviter_name: $data['inviter_name'] === null ? null : (string) $data['inviter_name'],
            role: ProjectRole::from((string) $data['role']),
            role_label: (string) $data['role_label'],
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['created_at'] = $this->created_at;
        $data['email'] = $this->email;
        $data['expires_at'] = $this->expires_at;
        $data['id'] = $this->id;
        $data['inviter_name'] = $this->inviter_name === null ? null : $this->inviter_name;
        $data['role'] = $this->role->value;
        $data['role_label'] = $this->role_label;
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
