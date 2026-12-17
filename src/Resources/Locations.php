<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Locations
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List locations.
     *
     * @param array{limit?: int, cursor?: string} $query
     * @return array<string, mixed> The `LocationList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/locations', $query);
    }
}
