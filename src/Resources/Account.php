<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Account
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * Retrieve the account.
     *
     * @return array<string, mixed> The `Account` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(): array
    {
        return $this->http->request('GET', '/account');
    }
}
