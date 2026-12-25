<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class SupportOverviewMetaOpenTicket
{
    public function __construct(
        public string $id,
        public ?bool $last_reply_from_you,
        public ?string $priority_label,
        public ?SupportOverviewMetaProject $project,
        public StatusData $status,
        public string $subject,
        public ?string $ticket_type_label,
        public string $updated_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            last_reply_from_you: $data['last_reply_from_you'] === null ? null : (bool) $data['last_reply_from_you'],
            priority_label: $data['priority_label'] === null ? null : (string) $data['priority_label'],
            project: $data['project'] === null ? null : SupportOverviewMetaProject::fromArray(self::objectValue($data['project'])),
            status: StatusData::fromArray(self::objectValue($data['status'])),
            subject: (string) $data['subject'],
            ticket_type_label: $data['ticket_type_label'] === null ? null : (string) $data['ticket_type_label'],
            updated_at: (string) $data['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['last_reply_from_you'] = $this->last_reply_from_you === null ? null : $this->last_reply_from_you;
        $data['priority_label'] = $this->priority_label === null ? null : $this->priority_label;
        $data['project'] = $this->project === null ? null : $this->project->toArray();
        $data['status'] = $this->status->toArray();
        $data['subject'] = $this->subject;
        $data['ticket_type_label'] = $this->ticket_type_label === null ? null : $this->ticket_type_label;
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
}
