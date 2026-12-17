<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Webhooks
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List webhook endpoints.
     *
     * @param array{limit?: int, cursor?: string} $query
     * @return array<string, mixed> The `WebhookEndpointList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listEndpoints(array $query = []): array
    {
        return $this->http->request('GET', '/webhook-endpoints', $query);
    }

    /**
     * Create a webhook endpoint.
     *
     * @param array<string, mixed> $body The `WebhookEndpointCreate` object.
     * @return array<string, mixed> The `WebhookEndpointCreated` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createEndpoint(array $body): array
    {
        return $this->http->request('POST', '/webhook-endpoints', [], $body);
    }

    /**
     * Update a webhook endpoint.
     *
     * @param array<string, mixed> $body The `WebhookEndpointUpdate` object.
     * @return array<string, mixed> The `WebhookEndpoint` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateEndpoint(string $id, array $body): array
    {
        return $this->http->request('PUT', '/webhook-endpoints/' . HttpClient::pathId($id), [], $body);
    }

    /**
     * Delete a webhook endpoint.
     *
     * @param array<string, mixed> $body The `DeleteWebhookEndpointBody` object.
     * @return array<string, mixed> The `WebhookEndpointDeleted` object.
     * @throws \Wonkka\WonkkaException
     */
    public function deleteEndpoint(string $id, array $body): array
    {
        return $this->http->request('POST', '/webhook-endpoints/' . HttpClient::pathId($id) . '/delete', [], $body);
    }

    /**
     * Send a test event.
     *
     * @param array<string, mixed> $body The `SendTestWebhookBody` object.
     * @return array<string, mixed> The `WebhookTest` object.
     * @throws \Wonkka\WonkkaException
     */
    public function sendTest(string $id, array $body): array
    {
        return $this->http->request('POST', '/webhook-endpoints/' . HttpClient::pathId($id) . '/test', [], $body);
    }

    /**
     * List an endpoint's deliveries.
     *
     * @param array{limit?: int, cursor?: string, status?: 'pending'|'delivered'|'failed'} $query
     * @return array<string, mixed> The `WebhookDeliveryList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listDeliveries(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/webhook-endpoints/' . HttpClient::pathId($id) . '/deliveries', $query);
    }

    /**
     * Send a delivery again.
     *
     * @param array<string, mixed> $body The `RetryWebhookDeliveryBody` object.
     * @return array<string, mixed> The `WebhookDelivery` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retryDelivery(string $id, array $body): array
    {
        return $this->http->request('POST', '/webhook-deliveries/' . HttpClient::pathId($id) . '/retry', [], $body);
    }
}
