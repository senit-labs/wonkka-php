<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Payments
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List payments.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'pending'|'pending_review'|'paid'|'refund_processing'|'refunded'|'disputed'|'failed'|'canceled'|'expired', method?: 'cash'|'bank_transfer'|'card'|'other', paid_after?: string, paid_before?: string, order_id?: string, booking_id?: string, enrollment_id?: string, membership_id?: string, work_order_id?: string, table_reservation_id?: string, customer_id?: string} $query
     * @return array<string, mixed> The `PaymentList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/payments', $query);
    }

    /**
     * Retrieve a payment.
     *
     * @return array<string, mixed> The `Payment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/payments/' . HttpClient::pathId($id));
    }

    /**
     * Ask a customer to pay.
     *
     * @param array<string, mixed> $body The `PaymentRequest` object.
     * @return array<string, mixed> The `Payment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createRequest(array $body): array
    {
        return $this->http->request('POST', '/payment-requests', [], $body);
    }

    /**
     * Annul a recorded payment.
     *
     * @param array<string, mixed> $body The `PaymentVoid` object.
     * @return array<string, mixed> The `Payment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function void(string $id, array $body): array
    {
        return $this->http->request('POST', '/payments/' . HttpClient::pathId($id) . '/void', [], $body);
    }

    /**
     * Confirm a transfer.
     *
     * @param array<string, mixed> $body The `PaymentConfirm` object.
     * @return array<string, mixed> The `Payment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function confirm(string $id, array $body): array
    {
        return $this->http->request('POST', '/payments/' . HttpClient::pathId($id) . '/confirm', [], $body);
    }

    /**
     * Reject a reported transfer.
     *
     * @param array<string, mixed> $body The `PaymentReject` object.
     * @return array<string, mixed> The `Payment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function reject(string $id, array $body): array
    {
        return $this->http->request('POST', '/payments/' . HttpClient::pathId($id) . '/reject', [], $body);
    }

    /**
     * Close a payment link.
     *
     * @param array<string, mixed> $body The `CancelPaymentRequestBody` object.
     * @return array<string, mixed> The `Payment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancelRequest(string $id, array $body): array
    {
        return $this->http->request('POST', '/payment-requests/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Charge while the buyer waits.
     *
     * @param array<string, mixed> $body The `LiveChargeCreate` object.
     * @return array<string, mixed> The `LiveCharge` object.
     * @throws \Wonkka\WonkkaException
     */
    public function startLiveCharge(array $body): array
    {
        return $this->http->request('POST', '/live-charges', [], $body);
    }

    /**
     * Retrieve a live charge.
     *
     * @return array<string, mixed> The `LiveCharge` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveLiveCharge(string $id): array
    {
        return $this->http->request('GET', '/live-charges/' . HttpClient::pathId($id));
    }

    /**
     * Call off a live charge.
     *
     * @param array<string, mixed> $body The `CancelLiveChargeBody` object.
     * @return array<string, mixed> The `LiveCharge` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancelLiveCharge(string $id, array $body): array
    {
        return $this->http->request('POST', '/live-charges/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Refund a payment.
     *
     * @param array<string, mixed> $body The `RefundCreate` object.
     * @return array<string, mixed> The `Refund` object.
     * @throws \Wonkka\WonkkaException
     */
    public function refund(string $id, array $body): array
    {
        return $this->http->request('POST', '/payments/' . HttpClient::pathId($id) . '/refunds', [], $body);
    }

    /**
     * List till shifts.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `CashShiftList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listCashShifts(array $query = []): array
    {
        return $this->http->request('GET', '/cash-shifts', $query);
    }

    /**
     * Retrieve a till shift.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `CashShiftDetail` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveCashShift(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/cash-shifts/' . HttpClient::pathId($id), $query);
    }

    /**
     * List refunds.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, payment_id?: string, status?: 'pending'|'completed'|'failed'|'in_review'} $query
     * @return array<string, mixed> The `RefundList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listRefunds(array $query = []): array
    {
        return $this->http->request('GET', '/refunds', $query);
    }

    /**
     * Retrieve a refund.
     *
     * @return array<string, mixed> The `Refund` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveRefund(string $id): array
    {
        return $this->http->request('GET', '/refunds/' . HttpClient::pathId($id));
    }

    /**
     * List disputes.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, payment_id?: string, status?: 'open'|'won'|'lost'} $query
     * @return array<string, mixed> The `DisputeList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listDisputes(array $query = []): array
    {
        return $this->http->request('GET', '/disputes', $query);
    }

    /**
     * Retrieve a dispute.
     *
     * @return array<string, mixed> The `Dispute` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveDispute(string $id): array
    {
        return $this->http->request('GET', '/disputes/' . HttpClient::pathId($id));
    }
}
