<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka;

/**
 * The Wonkka API. `new Wonkka($apiKey)`, then a method per endpoint,
 * grouped by resource: `$wonkka->products->list()`.
 *
 * `$timeout` is the seconds to wait for each answer; `$maxRetries` is
 * how many times a request that failed on the way or on Wonkka's side is
 * sent again (0 never retries).
 */
final class Wonkka
{
    public readonly Resources\Account $account;
    public readonly Resources\Locations $locations;
    public readonly Resources\Products $products;
    public readonly Resources\Discounts $discounts;
    public readonly Resources\Customers $customers;
    public readonly Resources\Records $records;
    public readonly Resources\Conversations $conversations;
    public readonly Resources\Surveys $surveys;
    public readonly Resources\Assistant $assistant;
    public readonly Resources\Orders $orders;
    public readonly Resources\Bookings $bookings;
    public readonly Resources\Classes $classes;
    public readonly Resources\Enrollments $enrollments;
    public readonly Resources\Memberships $memberships;
    public readonly Resources\Access $access;
    public readonly Resources\Payments $payments;
    public readonly Resources\WorkOrders $workOrders;
    public readonly Resources\DiningRoom $diningRoom;
    public readonly Resources\Invoices $invoices;
    public readonly Resources\Webhooks $webhooks;
    public readonly Resources\Events $events;

    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        string $baseUrl = 'https://api.wonkka.app/v1',
        float $timeout = 30.0,
        int $maxRetries = 2,
    ) {
        $http = new HttpClient($apiKey, $baseUrl, $timeout, $maxRetries);
        $this->account = new Resources\Account($http);
        $this->locations = new Resources\Locations($http);
        $this->products = new Resources\Products($http);
        $this->discounts = new Resources\Discounts($http);
        $this->customers = new Resources\Customers($http);
        $this->records = new Resources\Records($http);
        $this->conversations = new Resources\Conversations($http);
        $this->surveys = new Resources\Surveys($http);
        $this->assistant = new Resources\Assistant($http);
        $this->orders = new Resources\Orders($http);
        $this->bookings = new Resources\Bookings($http);
        $this->classes = new Resources\Classes($http);
        $this->enrollments = new Resources\Enrollments($http);
        $this->memberships = new Resources\Memberships($http);
        $this->access = new Resources\Access($http);
        $this->payments = new Resources\Payments($http);
        $this->workOrders = new Resources\WorkOrders($http);
        $this->diningRoom = new Resources\DiningRoom($http);
        $this->invoices = new Resources\Invoices($http);
        $this->webhooks = new Resources\Webhooks($http);
        $this->events = new Resources\Events($http);
    }
}
