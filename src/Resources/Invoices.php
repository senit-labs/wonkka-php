<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Invoices
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List invoices.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, kind?: 'invoice'|'credit_note', payment_id?: string, customer_id?: string} $query
     * @return array<string, mixed> The `InvoiceList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/invoices', $query);
    }

    /**
     * Retrieve an invoice.
     *
     * @return array<string, mixed> The `Invoice` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/invoices/' . HttpClient::pathId($id));
    }
}
