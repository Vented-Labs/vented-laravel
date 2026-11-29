<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\OrganizationRole;

final readonly class OrganizationMemberData
{
    /**
     * @param  list<string>  $granted_project_ids
     */
    public function __construct(
        public bool $all_projects,
        public string $email,
        public array $granted_project_ids,
        public int $granted_projects,
        public string $id,
        public string $name,
        public OrganizationRole $role,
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
            all_projects: (bool) $data['all_projects'],
            email: (string) $data['email'],
            granted_project_ids: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['granted_project_ids'])),
            granted_projects: (int) $data['granted_projects'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            role: OrganizationRole::from((string) $data['role']),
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
        $data['all_projects'] = $this->all_projects;
        $data['email'] = $this->email;
        $data['granted_project_ids'] = $this->granted_project_ids;
        $data['granted_projects'] = $this->granted_projects;
        $data['id'] = $this->id;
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

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
