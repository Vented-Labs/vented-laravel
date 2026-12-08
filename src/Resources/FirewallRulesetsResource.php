<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\FirewallRulesetData;
use Vented\Data\StoreFirewallRulesetData;
use Vented\Data\UpdateFirewallRulesetData;
use Vented\Results\CollectionResult;
use Vented\Results\NoContentResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class FirewallRulesetsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Create a firewall ruleset
     *
     * Operation: projects.firewall.rulesets.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<FirewallRulesetData>
     */
    public function create(string $project, StoreFirewallRulesetData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/firewall/rules')
            ->withPathParameters(['project' => $project])
            ->withBody([
                'data' => [
                    'type' => 'firewall_rulesets',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): FirewallRulesetData => FirewallRulesetData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Delete a firewall ruleset
     *
     * Operation: projects.firewall.rulesets.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $project, string $firewallRuleset, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/projects/{project}/firewall/rules/{firewallRuleset}')
            ->withPathParameters(['project' => $project, 'firewallRuleset' => $firewallRuleset])
            ->withQuery($query);

        return $operation->noContent();
    }

    /**
     * Show a firewall ruleset
     *
     * Operation: projects.firewall.rulesets.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<FirewallRulesetData>
     */
    public function find(string $project, string $firewallRuleset, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/firewall/rules/{firewallRuleset}')
            ->withPathParameters(['project' => $project, 'firewallRuleset' => $firewallRuleset])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): FirewallRulesetData => FirewallRulesetData::fromArray(self::attributes($resource, true)));
    }

    /**
     * List firewall rulesets
     *
     * Operation: projects.firewall.rulesets.index
     *
     * @param  array<string, mixed>  $query
     * @return CollectionResult<FirewallRulesetData>
     */
    public function list(string $project, array $query = []): CollectionResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/firewall/rules')
            ->withPathParameters(['project' => $project])
            ->withQuery($query);

        return $operation->collection(static fn (array $resource): FirewallRulesetData => FirewallRulesetData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Update a firewall ruleset
     *
     * Operation: projects.firewall.rulesets.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<FirewallRulesetData>
     */
    public function update(string $project, string $firewallRuleset, UpdateFirewallRulesetData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/firewall/rules/{firewallRuleset}')
            ->withPathParameters(['project' => $project, 'firewallRuleset' => $firewallRuleset])
            ->withBody([
                'data' => [
                    'type' => 'firewall_rulesets',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): FirewallRulesetData => FirewallRulesetData::fromArray(self::attributes($resource, true)));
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
