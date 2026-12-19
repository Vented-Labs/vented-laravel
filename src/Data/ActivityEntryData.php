<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\ActorKind;

final readonly class ActivityEntryData
{
    public function __construct(
        public string $action,
        public ?ActorKind $actor,
        public bool $by_current_token,
        public ?string $connection,
        public ?string $created_at,
        public ?string $environment_id,
        public string $id,
        public ?StatusData $outcome,
        public ?string $person,
        public ?ActivitySubjectData $subject,
        public ?string $tool,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: (string) $data['action'],
            actor: $data['actor'] === null ? null : ActorKind::from((string) $data['actor']),
            by_current_token: (bool) $data['by_current_token'],
            connection: $data['connection'] === null ? null : (string) $data['connection'],
            created_at: $data['created_at'] === null ? null : (string) $data['created_at'],
            environment_id: $data['environment_id'] === null ? null : (string) $data['environment_id'],
            id: (string) $data['id'],
            outcome: $data['outcome'] === null ? null : StatusData::fromArray(self::objectValue($data['outcome'])),
            person: $data['person'] === null ? null : (string) $data['person'],
            subject: $data['subject'] === null ? null : ActivitySubjectData::fromArray(self::objectValue($data['subject'])),
            tool: $data['tool'] === null ? null : (string) $data['tool'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['action'] = $this->action;
        $data['actor'] = $this->actor === null ? null : $this->actor->value;
        $data['by_current_token'] = $this->by_current_token;
        $data['connection'] = $this->connection === null ? null : $this->connection;
        $data['created_at'] = $this->created_at === null ? null : $this->created_at;
        $data['environment_id'] = $this->environment_id === null ? null : $this->environment_id;
        $data['id'] = $this->id;
        $data['outcome'] = $this->outcome === null ? null : $this->outcome->toArray();
        $data['person'] = $this->person === null ? null : $this->person;
        $data['subject'] = $this->subject === null ? null : $this->subject->toArray();
        $data['tool'] = $this->tool === null ? null : $this->tool;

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
