<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Discounts
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List promotions.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `PromotionList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listPromotions(array $query = []): array
    {
        return $this->http->request('GET', '/promotions', $query);
    }

    /**
     * List discount codes.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `DiscountCodeList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listCodes(array $query = []): array
    {
        return $this->http->request('GET', '/discount-codes', $query);
    }

    /**
     * Create a discount code.
     *
     * @param array<string, mixed> $body The `DiscountCodeCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `DiscountCode` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createCode(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/discount-codes', $query, $body);
    }

    /**
     * Check a discount code.
     *
     * @param array<string, mixed> $body The `DiscountCodeValidate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `DiscountCodeValidation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function validateCode(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/discount-codes/validate', $query, $body);
    }

    /**
     * List loyalty cards.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `LoyaltyProgramList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listLoyaltyPrograms(array $query = []): array
    {
        return $this->http->request('GET', '/loyalty-programs', $query);
    }

    /**
     * Retrieve a customer's loyalty cards.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `CustomerLoyalty` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveCustomerLoyalty(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/customers/' . HttpClient::pathId($id) . '/loyalty', $query);
    }

    /**
     * List gift cards.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, customer_id?: string} $query
     * @return array<string, mixed> The `GiftCardList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listGiftCards(array $query = []): array
    {
        return $this->http->request('GET', '/gift-cards', $query);
    }

    /**
     * Retrieve a gift card.
     *
     * @return array<string, mixed> The `GiftCard` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveGiftCard(string $id): array
    {
        return $this->http->request('GET', '/gift-cards/' . HttpClient::pathId($id));
    }

    /**
     * Sell a gift card.
     *
     * @param array<string, mixed> $body The `GiftCardCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `GiftCard` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createGiftCard(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/gift-cards', $query, $body);
    }

    /**
     * Cancel a gift card.
     *
     * @param array<string, mixed> $body The `CancelGiftCardBody` object.
     * @return array<string, mixed> The `GiftCard` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancelGiftCard(string $id, array $body): array
    {
        return $this->http->request('POST', '/gift-cards/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }
}
