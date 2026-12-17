<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Surveys
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List survey responses.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, kind?: 'service'|'agent', rating?: 'great'|'good'|'poor'|'helpful'|'unhelpful', customer_id?: string, responded_after?: string} $query
     * @return array<string, mixed> The `SurveyResponseList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listResponses(array $query = []): array
    {
        return $this->http->request('GET', '/survey-responses', $query);
    }
}
