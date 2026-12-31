<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Products
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List products.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, active?: bool, updated_after?: string, category_id?: string, kind?: 'item'|'family'|'bundle', parent_id?: string} $query
     * @return array<string, mixed> The `ProductList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/products', $query);
    }

    /**
     * Retrieve a product.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Product` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/products/' . HttpClient::pathId($id), $query);
    }

    /**
     * Sync products.
     *
     * @param array<string, mixed> $body The `ProductSyncRequest` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `ProductSync` object.
     * @throws \Wonkka\WonkkaException
     */
    public function sync(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/products/batch', $query, $body);
    }

    /**
     * Delete a product.
     *
     * @param array<string, mixed> $body The `DeleteProductBody` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `ProductDeleted` object.
     * @throws \Wonkka\WonkkaException
     */
    public function delete(string $id, array $body, array $query = []): array
    {
        return $this->http->request('POST', '/products/' . HttpClient::pathId($id) . '/delete', $query, $body);
    }

    /**
     * Adjust a product's stock.
     *
     * @param array<string, mixed> $body The `ProductStockAdjustRequest` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Product` object.
     * @throws \Wonkka\WonkkaException
     */
    public function adjustStock(string $id, array $body, array $query = []): array
    {
        return $this->http->request('POST', '/products/' . HttpClient::pathId($id) . '/stock', $query, $body);
    }

    /**
     * List a product's stock adjustments.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `StockAdjustmentList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listStockAdjustments(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/products/' . HttpClient::pathId($id) . '/stock-adjustments', $query);
    }

    /**
     * Mark products as sold out or available.
     *
     * @param array<string, mixed> $body The `ProductAvailabilityRequest` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `ProductAvailabilityList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function setAvailability(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/products/availability', $query, $body);
    }

    /**
     * Mark option answers sold out or back.
     *
     * @param array<string, mixed> $body The `OptionAnswerAvailabilityRequest` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `OptionAnswerAvailabilityList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function setOptionAnswersAvailability(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/product-options/availability', $query, $body);
    }

    /**
     * Sync a product's options.
     *
     * @param array<string, mixed> $body The `ProductOptionsSyncRequest` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Product` object.
     * @throws \Wonkka\WonkkaException
     */
    public function syncOptions(string $id, array $body, array $query = []): array
    {
        return $this->http->request('PUT', '/products/' . HttpClient::pathId($id) . '/options', $query, $body);
    }

    /**
     * List categories.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `CategoryList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listCategories(array $query = []): array
    {
        return $this->http->request('GET', '/categories', $query);
    }
}
