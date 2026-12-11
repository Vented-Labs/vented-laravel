<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class ProjectsHomeMeta
{
    /**
     * @param  list<array<string, mixed>>  $agent_clients
     * @param  list<DashboardProjectData>  $projects
     */
    public function __construct(
        public array $agent_clients,
        public int $ai_agents,
        public GettingStartedData $getting_started,
        public string $greeting,
        public string $mcp_server_url,
        public array $projects,
        public bool $two_factor_enabled,
        public ?StatusData $two_factor_status,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            agent_clients: array_map(static fn (mixed $value): array => self::objectValue($value), self::listValue($data['agent_clients'])),
            ai_agents: (int) $data['ai_agents'],
            getting_started: GettingStartedData::fromArray(self::objectValue($data['getting_started'])),
            greeting: (string) $data['greeting'],
            mcp_server_url: (string) $data['mcp_server_url'],
            projects: array_map(static fn (mixed $value): DashboardProjectData => DashboardProjectData::fromArray(self::objectValue($value)), self::listValue($data['projects'])),
            two_factor_enabled: (bool) $data['two_factor_enabled'],
            two_factor_status: $data['two_factor_status'] === null ? null : StatusData::fromArray(self::objectValue($data['two_factor_status'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['agent_clients'] = $this->agent_clients;
        $data['ai_agents'] = $this->ai_agents;
        $data['getting_started'] = $this->getting_started->toArray();
        $data['greeting'] = $this->greeting;
        $data['mcp_server_url'] = $this->mcp_server_url;
        $data['projects'] = array_map(static fn (DashboardProjectData $value) => $value->toArray(), $this->projects);
        $data['two_factor_enabled'] = $this->two_factor_enabled;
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
