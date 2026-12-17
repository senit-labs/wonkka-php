<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Classes
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List classes.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'scheduled'|'canceled', starts_after?: string, starts_before?: string} $query
     * @return array<string, mixed> The `ClassList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/classes', $query);
    }

    /**
     * Retrieve a class.
     *
     * @return array<string, mixed> The `ClassSession` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/classes/' . HttpClient::pathId($id));
    }

    /**
     * Cancel a class.
     *
     * @param array<string, mixed> $body The `ClassCancel` object.
     * @return array<string, mixed> The `ClassSession` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancel(string $id, array $body): array
    {
        return $this->http->request('POST', '/classes/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * List class services.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `ClassServiceList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listServices(array $query = []): array
    {
        return $this->http->request('GET', '/class-services', $query);
    }

    /**
     * List class schedules.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, service_id?: string} $query
     * @return array<string, mixed> The `ClassScheduleList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listSchedules(array $query = []): array
    {
        return $this->http->request('GET', '/class-schedules', $query);
    }
}
