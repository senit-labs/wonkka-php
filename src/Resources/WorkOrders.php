<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class WorkOrders
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List work order stages.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `WorkOrderStageList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listStages(array $query = []): array
    {
        return $this->http->request('GET', '/work-order-stages', $query);
    }

    /**
     * List asset kinds.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `AssetKindList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listAssetKinds(array $query = []): array
    {
        return $this->http->request('GET', '/asset-kinds', $query);
    }

    /**
     * List assets.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, customer_id?: string, kind_id?: string, updated_after?: string} $query
     * @return array<string, mixed> The `AssetList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listAssets(array $query = []): array
    {
        return $this->http->request('GET', '/assets', $query);
    }

    /**
     * Retrieve an asset.
     *
     * @return array<string, mixed> The `Asset` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveAsset(string $id): array
    {
        return $this->http->request('GET', '/assets/' . HttpClient::pathId($id));
    }

    /**
     * Create an asset.
     *
     * @param array<string, mixed> $body The `AssetCreate` object.
     * @return array<string, mixed> The `Asset` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createAsset(array $body): array
    {
        return $this->http->request('POST', '/assets', [], $body);
    }

    /**
     * Update an asset.
     *
     * @param array<string, mixed> $body The `AssetUpdate` object.
     * @return array<string, mixed> The `Asset` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateAsset(string $id, array $body): array
    {
        return $this->http->request('PUT', '/assets/' . HttpClient::pathId($id), [], $body);
    }

    /**
     * List work orders.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, customer_id?: string, asset_id?: string, stage_id?: string, status?: 'open'|'delivered'|'canceled', updated_after?: string} $query
     * @return array<string, mixed> The `WorkOrderList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/work-orders', $query);
    }

    /**
     * Retrieve a work order.
     *
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/work-orders/' . HttpClient::pathId($id));
    }

    /**
     * Create a work order.
     *
     * @param array<string, mixed> $body The `WorkOrderCreate` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function create(array $body): array
    {
        return $this->http->request('POST', '/work-orders', [], $body);
    }

    /**
     * Update a work order.
     *
     * @param array<string, mixed> $body The `WorkOrderUpdate` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function update(string $id, array $body): array
    {
        return $this->http->request('PUT', '/work-orders/' . HttpClient::pathId($id), [], $body);
    }

    /**
     * Add an item to a work order.
     *
     * @param array<string, mixed> $body The `WorkOrderItemCreate` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function addItem(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/items', [], $body);
    }

    /**
     * Update a work order item.
     *
     * @param array<string, mixed> $body The `WorkOrderItemUpdate` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function updateItem(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/items/update', [], $body);
    }

    /**
     * Delete a work order item.
     *
     * @param array<string, mixed> $body The `WorkOrderItemDelete` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function deleteItem(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/items/delete', [], $body);
    }

    /**
     * Send a work order's quote.
     *
     * @param array<string, mixed> $body The `SendWorkOrderQuoteBody` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function sendQuote(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/quote', [], $body);
    }

    /**
     * Record answers to a work order's items.
     *
     * @param array<string, mixed> $body The `WorkOrderDecisions` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function decideItems(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/decisions', [], $body);
    }

    /**
     * Move a work order to another stage.
     *
     * @param array<string, mixed> $body The `WorkOrderMove` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function move(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/move', [], $body);
    }

    /**
     * Record a work order's payment collected elsewhere.
     *
     * @param array<string, mixed> $body The `WorkOrderPayment` object.
     * @return array<string, mixed> The `WorkOrder` object.
     * @throws \Wonkka\WonkkaException
     */
    public function recordPayment(string $id, array $body): array
    {
        return $this->http->request('POST', '/work-orders/' . HttpClient::pathId($id) . '/payments', [], $body);
    }
}
