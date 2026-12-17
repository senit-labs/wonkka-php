# Wonkka PHP SDK

The official client for the [Wonkka API](https://wonkka.app/developers). It
needs PHP 8.1 with the curl and json extensions, and nothing else.

```bash
composer require wonkka/wonkka-php
```

```php
use Wonkka\Wonkka;

$wonkka = new Wonkka(getenv('WONKKA_API_KEY'));

$orders = $wonkka->orders->list(['status' => 'confirmed'])['data'];
```

A key that starts with `wk_test_` talks to the sandbox: no money moves and no
real customer is written to.

Using Laravel? [wonkka/wonkka-laravel](https://github.com/senit-labs/wonkka-laravel)
adds the configuration, a facade and a middleware for webhooks.

## Every page of a list

```php
use Wonkka\Paginator;

foreach (Paginator::each($wonkka->products->list(...), ['limit' => 100]) as $product) {
    echo $product['name'], "\n";
}
```

## Errors

A request the API refuses throws a `WonkkaException`. Branch on its
`errorCode`, which never changes; the message is for people.

```php
use Wonkka\WonkkaException;

try {
    $wonkka->orders->progress($orderId, ['status' => 'ready']);
} catch (WonkkaException $error) {
    if ($error->errorCode !== 'order.cannot_move') {
        throw $error;
    }
}
```

It also carries the `status`, the `requestId` to quote when asking for help,
and the `issues` of a request that was not valid. A request that never got an
answer, once its retries ran out, throws a `ConnectionException` instead.

## Timeouts and retries

```php
$wonkka = new Wonkka(getenv('WONKKA_API_KEY'), timeout: 10.0, maxRetries: 0);
```

`timeout` is the seconds to wait for each answer, 30 by default. A request
that got none, or that failed on Wonkka's side (408, 429, 500, 502, 503,
504), is sent again up to `maxRetries` times, 2 by default, waiting a little
longer each time or what `Retry-After` says. `0` never retries.

Every write carries an `Idempotency-Key` of its own, the same on each retry,
so a write whose answer was lost is never applied twice.

## Webhooks

`Webhooks::verify` checks the signature against the raw body and returns the
event. It throws a `WebhookVerificationException` when the request does not
come from Wonkka.

```php
use Wonkka\Webhooks;

$secret = getenv('WONKKA_WEBHOOK_SECRET');
if ($secret === false || $secret === '') {
    throw new RuntimeException('Set WONKKA_WEBHOOK_SECRET to receive Wonkka webhooks.');
}

$event = Webhooks::verify(file_get_contents('php://input'), getallheaders(), $secret);
if ($event['type'] === 'order.created') {
    $order = $event['data'];
}
```

The client is generated from the API's contract, so its methods are always
the ones the API answers.
