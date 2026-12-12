<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class SecuritySummaryData
{
    public function __construct(
        public int $blocked_24h,
        public int $dependencies_total,
        public int $monitored_count,
        public int $patched_count,
        public int $unpatched_count,
        public int $vulnerabilities_total,
        public int $would_block_24h,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            blocked_24h: (int) $data['blocked_24h'],
            dependencies_total: (int) $data['dependencies_total'],
            monitored_count: (int) $data['monitored_count'],
            patched_count: (int) $data['patched_count'],
            unpatched_count: (int) $data['unpatched_count'],
            vulnerabilities_total: (int) $data['vulnerabilities_total'],
            would_block_24h: (int) $data['would_block_24h'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['blocked_24h'] = $this->blocked_24h;
        $data['dependencies_total'] = $this->dependencies_total;
        $data['monitored_count'] = $this->monitored_count;
        $data['patched_count'] = $this->patched_count;
        $data['unpatched_count'] = $this->unpatched_count;
        $data['vulnerabilities_total'] = $this->vulnerabilities_total;
        $data['would_block_24h'] = $this->would_block_24h;

        return $data;
    }
}
