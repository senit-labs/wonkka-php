<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class DiningRoom
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List tables.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `DiningTableList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listTables(array $query = []): array
    {
        return $this->http->request('GET', '/tables', $query);
    }

    /**
     * Retrieve the dining room's settings.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `DiningSettings` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveDiningSettings(array $query = []): array
    {
        return $this->http->request('GET', '/dining-settings', $query);
    }

    /**
     * List table bills.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'open'|'closed', table_id?: string, opened_after?: string} $query
     * @return array<string, mixed> The `TableBillList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listTableBills(array $query = []): array
    {
        return $this->http->request('GET', '/table-bills', $query);
    }

    /**
     * Retrieve a table bill.
     *
     * @return array<string, mixed> The `TableBill` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveTableBill(string $id): array
    {
        return $this->http->request('GET', '/table-bills/' . HttpClient::pathId($id));
    }

    /**
     * Open a table's bill.
     *
     * @param array<string, mixed> $body The `TableBillCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `TableBill` object.
     * @throws \Wonkka\WonkkaException
     */
    public function openTableBill(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/table-bills', $query, $body);
    }

    /**
     * Update a table bill.
     *
     * @param array<string, mixed> $body The `TableBillUpdate` object.
     * @return array<string, mixed> The `TableBill` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateTableBill(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-bills/' . HttpClient::pathId($id), [], $body);
    }

    /**
     * Order for a table.
     *
     * @param array<string, mixed> $body The `TableBillOrder` object.
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createTableBillOrder(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-bills/' . HttpClient::pathId($id) . '/orders', [], $body);
    }

    /**
     * Move a bill to another table.
     *
     * @param array<string, mixed> $body The `TableBillMove` object.
     * @return array<string, mixed> The `TableBill` object.
     * @throws \Wonkka\WonkkaException
     */
    public function moveTableBill(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-bills/' . HttpClient::pathId($id) . '/move', [], $body);
    }

    /**
     * Record a table's payment.
     *
     * @param array<string, mixed> $body The `TableBillPayment` object.
     * @return array<string, mixed> The `TableBill` object.
     * @throws \Wonkka\WonkkaException
     */
    public function recordTableBillPayment(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-bills/' . HttpClient::pathId($id) . '/payments', [], $body);
    }

    /**
     * Close a table's bill.
     *
     * @param array<string, mixed> $body The `CloseTableBillBody` object.
     * @return array<string, mixed> The `TableBill` object.
     * @throws \Wonkka\WonkkaException
     */
    public function closeTableBill(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-bills/' . HttpClient::pathId($id) . '/close', [], $body);
    }

    /**
     * Retrieve the free times for a table.
     *
     * @param array{location_id?: string, date: string, guests: int, area_id?: string} $query
     * @return array<string, mixed> The `TableAvailability` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveTableAvailability(array $query): array
    {
        return $this->http->request('GET', '/table-availability', $query);
    }

    /**
     * List table reservations.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'awaiting_deposit'|'confirmed'|'seated'|'no_show'|'canceled', starts_after?: string, starts_before?: string, customer_id?: string} $query
     * @return array<string, mixed> The `TableReservationList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listTableReservations(array $query = []): array
    {
        return $this->http->request('GET', '/table-reservations', $query);
    }

    /**
     * Retrieve a table reservation.
     *
     * @return array<string, mixed> The `TableReservation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveTableReservation(string $id): array
    {
        return $this->http->request('GET', '/table-reservations/' . HttpClient::pathId($id));
    }

    /**
     * Reserve a table.
     *
     * @param array<string, mixed> $body The `TableReservationCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `TableReservation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createTableReservation(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/table-reservations', $query, $body);
    }

    /**
     * Update a table reservation.
     *
     * @param array<string, mixed> $body The `TableReservationUpdate` object.
     * @return array<string, mixed> The `TableReservation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateTableReservation(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-reservations/' . HttpClient::pathId($id), [], $body);
    }

    /**
     * Cancel a table reservation.
     *
     * @param array<string, mixed> $body The `TableReservationCancel` object.
     * @return array<string, mixed> The `TableReservation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancelTableReservation(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-reservations/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Seat a table reservation.
     *
     * @param array<string, mixed> $body The `TableReservationSeat` object.
     * @return array<string, mixed> The `TableReservation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function seatTableReservation(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-reservations/' . HttpClient::pathId($id) . '/seat', [], $body);
    }

    /**
     * Mark a table reservation as a no-show.
     *
     * @param array<string, mixed> $body The `MarkTableReservationNoShowBody` object.
     * @return array<string, mixed> The `TableReservation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function markTableReservationNoShow(string $id, array $body): array
    {
        return $this->http->request('POST', '/table-reservations/' . HttpClient::pathId($id) . '/no-show', [], $body);
    }
}
