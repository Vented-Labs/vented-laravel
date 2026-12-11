<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitRepositoryBuildData
{
    public function __construct(
        public string $branch,
        public string $id,
        public string $name,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            branch: (string) $data['branch'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['branch'] = $this->branch;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['url'] = $this->url;

        return $data;
    }
}
