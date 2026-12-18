<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Records
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List record types.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `RecordTypeList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listTypes(array $query = []): array
    {
        return $this->http->request('GET', '/record-types', $query);
    }

    /**
     * Retrieve how a customer stands with their records.
     *
     * @param array{location_id?: string, attendee_name?: string} $query
     * @return array<string, mixed> The `CustomerRecordStanding` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveCustomerStanding(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/customers/' . HttpClient::pathId($id) . '/record-standing', $query);
    }

    /**
     * List a customer's records.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, record_type_id?: string} $query
     * @return array<string, mixed> The `CustomerRecordList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listCustomer(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/customers/' . HttpClient::pathId($id) . '/records', $query);
    }

    /**
     * Ask a customer for a record.
     *
     * @param array<string, mixed> $body The `RecordRequestCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `RecordRequest` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createRequest(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/record-requests', $query, $body);
    }

    /**
     * Cancel a record request.
     *
     * @param array<string, mixed> $body The `CancelRecordRequestBody` object.
     * @return array<string, mixed> The `RecordRequest` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancelRequest(string $id, array $body): array
    {
        return $this->http->request('POST', '/record-requests/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }
}
