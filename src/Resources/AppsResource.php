<?php

declare(strict_types=1);

namespace Vented\Resources;

use Vented\Data\AppData;
use Vented\Data\AppLifecycleData;
use Vented\Data\AppSecurityData;
use Vented\Data\AppSetupData;
use Vented\Data\AppStorageSlotsData;
use Vented\Data\AppStorageSlotsQueryData;
use Vented\Data\AppTrafficData;
use Vented\Data\StoreAppData;
use Vented\Data\UpdateAppData;
use Vented\Results\NoContentResult;
use Vented\Results\PaginatedResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final readonly class AppsResource
{
    public function __construct(private Vented $client) {}

    /**
     * Show app configuration
     *
     * Operation: projects.apps.configuration
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function configuration(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/configuration')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Deploy a new app
     *
     * Operation: projects.apps.store
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function create(string $project, string $environment, StoreAppData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'apps',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Delete an app
     *
     * Operation: projects.apps.destroy
     *
     * @param  array<string, mixed>  $query
     */
    public function delete(string $project, string $environment, string $app, array $query = []): NoContentResult
    {
        $operation = $this->client->operation('DELETE', '/projects/{project}/{environment}/apps/{app}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->noContent();
    }

    /**
     * Show app overview
     *
     * Operation: projects.apps.show
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function find(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * List apps for an environment
     *
     * Operation: projects.apps.index
     *
     * @param  array<string, mixed>  $query
     * @return PaginatedResult<AppData>
     */
    public function list(string $project, string $environment, array $query = []): PaginatedResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withQuery($query);

        return $operation->paginated(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Restart an app
     *
     * Operation: projects.apps.restart
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function restart(string $project, string $environment, string $app, AppLifecycleData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/restart')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withBody([
                'data' => [
                    'type' => 'apps',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show app security
     *
     * Operation: projects.apps.security
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppSecurityData>
     */
    public function security(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/security')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppSecurityData => AppSecurityData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show app installation credentials
     *
     * Operation: projects.apps.setup
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppSetupData>
     */
    public function setup(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/setup')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppSetupData => AppSetupData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Put an app's environment to sleep
     *
     * Operation: projects.apps.sleep
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function sleep(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/sleep')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Start an app
     *
     * Operation: projects.apps.start
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function start(string $project, string $environment, string $app, AppLifecycleData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/start')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withBody([
                'data' => [
                    'type' => 'apps',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Stop an app
     *
     * Operation: projects.apps.stop
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function stop(string $project, string $environment, string $app, AppLifecycleData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/stop')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withBody([
                'data' => [
                    'type' => 'apps',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show app storage attachments
     *
     * Operation: projects.apps.storage
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function storage(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/storage')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Evaluate storage slots for a draft configuration
     *
     * Operation: projects.apps.storage-slots
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppStorageSlotsData>
     */
    public function storageSlots(string $project, string $environment, AppStorageSlotsQueryData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/storage-slots')
            ->withPathParameters(['project' => $project, 'environment' => $environment])
            ->withBody([
                'data' => [
                    'type' => 'app_storage_slots',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppStorageSlotsData => AppStorageSlotsData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show app terminal access
     *
     * Operation: projects.apps.terminal
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function terminal(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/terminal')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Show app traffic
     *
     * Operation: projects.apps.traffic
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppTrafficData>
     */
    public function traffic(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('GET', '/projects/{project}/{environment}/apps/{app}/traffic')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppTrafficData => AppTrafficData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Update app configuration
     *
     * Operation: projects.apps.update
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function update(string $project, string $environment, string $app, UpdateAppData $data, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('PATCH', '/projects/{project}/{environment}/apps/{app}')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withBody([
                'data' => [
                    'type' => 'apps',
                    'attributes' => $data->toArray(),
                ],
            ])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
    }

    /**
     * Wake an app's environment
     *
     * Operation: projects.apps.wake
     *
     * @param  array<string, mixed>  $query
     * @return ResourceResult<AppData>
     */
    public function wake(string $project, string $environment, string $app, array $query = []): ResourceResult
    {
        $operation = $this->client->operation('POST', '/projects/{project}/{environment}/apps/{app}/wake')
            ->withPathParameters(['project' => $project, 'environment' => $environment, 'app' => $app])
            ->withQuery($query);

        return $operation->resource(static fn (array $resource): AppData => AppData::fromArray(self::attributes($resource, true)));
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
