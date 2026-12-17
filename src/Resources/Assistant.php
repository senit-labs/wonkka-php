<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Assistant
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * Retrieve the assistant's knowledge.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `AssistantKnowledge` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveKnowledge(array $query = []): array
    {
        return $this->http->request('GET', '/assistant/knowledge', $query);
    }

    /**
     * Update the assistant's knowledge.
     *
     * @param array<string, mixed> $body The `AssistantKnowledgeWrite` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `AssistantKnowledge` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateKnowledge(array $body, array $query = []): array
    {
        return $this->http->request('PUT', '/assistant/knowledge', $query, $body);
    }
}
