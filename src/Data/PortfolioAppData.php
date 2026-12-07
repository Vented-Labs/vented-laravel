<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PortfolioAppData
{
    /**
     * @param  list<PortfolioSiblingRef>  $siblings
     */
    public function __construct(
        public ?PortfolioDeployRef $deploy,
        public PortfolioEnvironmentRef $environment,
        public string $id,
        public ?InstallableRef $installable,
        public string $name,
        public PortfolioProjectRef $project,
        public array $siblings,
        public StatusData $status,
        public string $updated_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            deploy: $data['deploy'] === null ? null : PortfolioDeployRef::fromArray(self::objectValue($data['deploy'])),
            environment: PortfolioEnvironmentRef::fromArray(self::objectValue($data['environment'])),
            id: (string) $data['id'],
            installable: $data['installable'] === null ? null : InstallableRef::fromArray(self::objectValue($data['installable'])),
            name: (string) $data['name'],
            project: PortfolioProjectRef::fromArray(self::objectValue($data['project'])),
            siblings: array_map(static fn (mixed $value): PortfolioSiblingRef => PortfolioSiblingRef::fromArray(self::objectValue($value)), self::listValue($data['siblings'])),
            status: StatusData::fromArray(self::objectValue($data['status'])),
            updated_at: (string) $data['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['deploy'] = $this->deploy === null ? null : $this->deploy->toArray();
        $data['environment'] = $this->environment->toArray();
        $data['id'] = $this->id;
        $data['installable'] = $this->installable === null ? null : $this->installable->toArray();
        $data['name'] = $this->name;
        $data['project'] = $this->project->toArray();
        $data['siblings'] = array_map(static fn (PortfolioSiblingRef $value) => $value->toArray(), $this->siblings);
        $data['status'] = $this->status->toArray();
        $data['updated_at'] = $this->updated_at;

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
