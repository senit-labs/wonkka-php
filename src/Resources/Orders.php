<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Orders
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List orders.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'pending_payment'|'confirmed'|'completed'|'canceled'|'expired', created_after?: string, created_before?: string, updated_after?: string, customer_id?: string, external_id?: string} $query
     * @return array<string, mixed> The `OrderList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/orders', $query);
    }

    /**
     * Retrieve an order.
     *
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/orders/' . HttpClient::pathId($id));
    }

    /**
     * Create an order.
     *
     * @param array<string, mixed> $body The `OrderCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function create(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/orders', $query, $body);
    }

    /**
     * Retrieve delivery options.
     *
     * @param array{location_id?: string, date?: string, zone_id?: string} $query
     * @return array<string, mixed> The `DeliveryOptions` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveDeliveryOptions(array $query = []): array
    {
        return $this->http->request('GET', '/delivery-options', $query);
    }

    /**
     * Move an order forward.
     *
     * @param array<string, mixed> $body The `OrderProgress` object.
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function progress(string $id, array $body): array
    {
        return $this->http->request('POST', '/orders/' . HttpClient::pathId($id) . '/progress', [], $body);
    }

    /**
     * Cancel an order.
     *
     * @param array<string, mixed> $body The `OrderCancel` object.
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancel(string $id, array $body): array
    {
        return $this->http->request('POST', '/orders/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Change an order.
     *
     * @param array<string, mixed> $body The `OrderUpdate` object.
     * @return array<string, mixed> The `OrderChange` object.
     * @throws \Wonkka\WonkkaException
     */
    public function update(string $id, array $body): array
    {
        return $this->http->request('PUT', '/orders/' . HttpClient::pathId($id), [], $body);
    }

    /**
     * Record a payment collected elsewhere.
     *
     * @param array<string, mixed> $body The `OrderPayment` object.
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function recordPayment(string $id, array $body): array
    {
        return $this->http->request('POST', '/orders/' . HttpClient::pathId($id) . '/payments', [], $body);
    }

    /**
     * Quote an order.
     *
     * @param array<string, mixed> $body The `OrderCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `OrderQuote` object.
     * @throws \Wonkka\WonkkaException
     */
    public function quote(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/orders/quote', $query, $body);
    }

    /**
     * Retrieve order settings.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `OrderSettings` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveSettings(array $query = []): array
    {
        return $this->http->request('GET', '/order-settings', $query);
    }

    /**
     * Reschedule an order.
     *
     * @param array<string, mixed> $body The `OrderReschedule` object.
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function reschedule(string $id, array $body): array
    {
        return $this->http->request('POST', '/orders/' . HttpClient::pathId($id) . '/reschedule', [], $body);
    }

    /**
     * Announce a delay.
     *
     * @param array<string, mixed> $body The `OrderDelay` object.
     * @return array<string, mixed> The `Order` object.
     * @throws \Wonkka\WonkkaException
     */
    public function delay(string $id, array $body): array
    {
        return $this->http->request('POST', '/orders/' . HttpClient::pathId($id) . '/delay', [], $body);
    }

    /**
     * List quotes.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, customer_id?: string, created_after?: string} $query
     * @return array<string, mixed> The `QuoteList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listQuotes(array $query = []): array
    {
        return $this->http->request('GET', '/quotes', $query);
    }

    /**
     * Retrieve a quote.
     *
     * @return array<string, mixed> The `Quote` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveQuote(string $id): array
    {
        return $this->http->request('GET', '/quotes/' . HttpClient::pathId($id));
    }
}
