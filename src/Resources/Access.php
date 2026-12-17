<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Access
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * Check access.
     *
     * @param array<string, mixed> $body The `AccessCheckCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `AccessCheck` object.
     * @throws \Wonkka\WonkkaException
     */
    public function check(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/access-checks', $query, $body);
    }

    /**
     * Create a check-in.
     *
     * @param array<string, mixed> $body The `CheckInCreate` object.
     * @return array<string, mixed> The `CheckIn` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createCheckIn(array $body): array
    {
        return $this->http->request('POST', '/check-ins', [], $body);
    }

    /**
     * List check-ins.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, customer_id?: string, checked_in_after?: string, checked_in_before?: string} $query
     * @return array<string, mixed> The `CheckInList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listCheckIns(array $query = []): array
    {
        return $this->http->request('GET', '/check-ins', $query);
    }
}
