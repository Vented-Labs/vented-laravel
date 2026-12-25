<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class InvoiceData
{
    public function __construct(
        public string $currency,
        public string $date,
        public ?StatusData $display_status,
        public string $download_url,
        public string $id,
        public ?string $number,
        public ?string $project_name,
        public string $status,
        public int $total,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) $data['currency'],
            date: (string) $data['date'],
            display_status: $data['display_status'] === null ? null : StatusData::fromArray(self::objectValue($data['display_status'])),
            download_url: (string) $data['download_url'],
            id: (string) $data['id'],
            number: $data['number'] === null ? null : (string) $data['number'],
            project_name: $data['project_name'] === null ? null : (string) $data['project_name'],
            status: (string) $data['status'],
            total: (int) $data['total'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['currency'] = $this->currency;
        $data['date'] = $this->date;
        $data['display_status'] = $this->display_status === null ? null : $this->display_status->toArray();
        $data['download_url'] = $this->download_url;
        $data['id'] = $this->id;
        $data['number'] = $this->number === null ? null : $this->number;
        $data['project_name'] = $this->project_name === null ? null : $this->project_name;
        $data['status'] = $this->status;
        $data['total'] = $this->total;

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
