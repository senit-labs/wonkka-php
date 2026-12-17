<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Customers
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List customers.
     *
     * @param array{limit?: int, cursor?: string, phone?: string, email?: string, document_number?: string, external_id?: string, updated_after?: string, query?: string} $query
     * @return array<string, mixed> The `CustomerList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/customers', $query);
    }

    /**
     * Retrieve a customer.
     *
     * @return array<string, mixed> The `Customer` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/customers/' . HttpClient::pathId($id));
    }

    /**
     * Create or update a customer.
     *
     * @param array<string, mixed> $body The `CustomerWrite` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Customer` object.
     * @throws \Wonkka\WonkkaException
     */
    public function sync(string $id, array $body, array $query = []): array
    {
        return $this->http->request('PUT', '/customers/' . HttpClient::pathId($id), $query, $body);
    }

    /**
     * Retrieve a customer's insights.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `CustomerInsights` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveInsights(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/customers/' . HttpClient::pathId($id) . '/insights', $query);
    }

    /**
     * Retrieve a customer's notes.
     *
     * @return array<string, mixed> The `CustomerNotes` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveNotes(string $id): array
    {
        return $this->http->request('GET', '/customers/' . HttpClient::pathId($id) . '/notes');
    }

    /**
     * Replace a customer's notes.
     *
     * @param array<string, mixed> $body The `CustomerNotesWrite` object.
     * @return array<string, mixed> The `CustomerNotes` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateNotes(string $id, array $body): array
    {
        return $this->http->request('PUT', '/customers/' . HttpClient::pathId($id) . '/notes', [], $body);
    }
}
