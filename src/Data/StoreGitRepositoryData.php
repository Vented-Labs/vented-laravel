<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StoreGitRepositoryData
{
    public function __construct(
        public string $git_connection_id,
        public string $repository_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            git_connection_id: (string) $data['git_connection_id'],
            repository_id: (string) $data['repository_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['git_connection_id'] = $this->git_connection_id;
        $data['repository_id'] = $this->repository_id;

        return $data;
    }
}
