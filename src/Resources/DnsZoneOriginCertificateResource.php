<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\CertificateData;
use Vented\Data\InstallOriginCertificateData;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class DnsZoneOriginCertificateResource
{
    public function __construct(private Vented $client) {}

    /**
     * Issue and install a provider Origin Certificate
     *
     * Operation: projects.dns.zones.origin-certificate.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<CertificateData>
     */
    public function create(string $project, string $zone, InstallOriginCertificateData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/dns/zones/{zone}/origin-certificate')
            ->withPathParameters(['project' => $project, 'zone' => $zone])
            ->withBody([
                'data' => [
                    'type' => 'certificates',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): CertificateData => CertificateData::fromArray(self::attributes($resource, true)));
    }

    /**
     * @param  array<string, mixed>  $resource
     * @return array<string, mixed>
     */
    private static function attributes(array $resource, bool $includeId): array
    {
        $attributes = $resource['attributes'] ?? null;

        if (! is_array($attributes) || array_is_list($attributes)) {
            throw new \UnexpectedValueException('The JSON:API resource attributes must be an object.');
        }

        if ($includeId) {
            $id = $resource['id'] ?? null;

            if (! is_string($id)) {
                throw new \UnexpectedValueException('The JSON:API resource id must be a string.');
            }

            $attributes['id'] = $id;
        }

        return $attributes;
    }
}
