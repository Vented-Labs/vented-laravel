<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\ProjectRole;

final readonly class ProjectMemberData
{
    public function __construct(
        public bool $can_update_role,
        public string $email,
        public bool $from_organization,
        public string $id,
        public bool $is_owner,
        public string $name,
        public ProjectRole $role,
        public string $role_label,
        public ?bool $two_factor_enabled,
        public ?StatusData $two_factor_status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update_role: (bool) $data['can_update_role'],
            email: (string) $data['email'],
            from_organization: (bool) $data['from_organization'],
            id: (string) $data['id'],
            is_owner: (bool) $data['is_owner'],
            name: (string) $data['name'],
            role: ProjectRole::from((string) $data['role']),
            role_label: (string) $data['role_label'],
            two_factor_enabled: $data['two_factor_enabled'] === null ? null : (bool) $data['two_factor_enabled'],
            two_factor_status: $data['two_factor_status'] === null ? null : StatusData::fromArray(self::objectValue($data['two_factor_status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update_role'] = $this->can_update_role;
        $data['email'] = $this->email;
        $data['from_organization'] = $this->from_organization;
        $data['id'] = $this->id;
        $data['is_owner'] = $this->is_owner;
        $data['name'] = $this->name;
        $data['role'] = $this->role->value;
        $data['role_label'] = $this->role_label;
        $data['two_factor_enabled'] = $this->two_factor_enabled === null ? null : $this->two_factor_enabled;
        $data['two_factor_status'] = $this->two_factor_status === null ? null : $this->two_factor_status->toArray();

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
