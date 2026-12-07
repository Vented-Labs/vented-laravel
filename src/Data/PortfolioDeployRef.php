<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PortfolioDeployRef
{
    public function __construct(
        public ?string $commit_sha,
        public ?string $completed_at,
        public ?string $message,
        public ?string $ref,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            commit_sha: $data['commit_sha'] === null ? null : (string) $data['commit_sha'],
            completed_at: $data['completed_at'] === null ? null : (string) $data['completed_at'],
            message: $data['message'] === null ? null : (string) $data['message'],
            ref: $data['ref'] === null ? null : (string) $data['ref'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['commit_sha'] = $this->commit_sha === null ? null : $this->commit_sha;
        $data['completed_at'] = $this->completed_at === null ? null : $this->completed_at;
        $data['message'] = $this->message === null ? null : $this->message;
        $data['ref'] = $this->ref === null ? null : $this->ref;

        return $data;
    }
}
