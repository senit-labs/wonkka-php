<?php

declare(strict_types=1);

namespace Wonkka;

final class Webhooks
{
    /**
     * The event of a webhook, once its signature is checked. `$body` is the
     * raw request body, before any parsing.
     *
     * @param array<string, string|list<string>> $headers
     * @return array<string, mixed>
     * @throws WebhookVerificationException
     */
    public static function verify(
        string $body,
        array $headers,
        #[\SensitiveParameter] string $secret,
        int $toleranceSeconds = 300,
    ): array
    {
        $found = [];
        foreach ($headers as $name => $value) {
            // Frameworks give each header as a list of its values.
            $found[strtolower((string) $name)] = is_array($value) ? (string) ($value[0] ?? '') : (string) $value;
        }
        $id = $found['webhook-id'] ?? '';
        $timestamp = $found['webhook-timestamp'] ?? '';
        $signatures = $found['webhook-signature'] ?? '';
        if ($id === '' || $timestamp === '' || $signatures === '') {
            throw new WebhookVerificationException('The webhook is missing its signature headers.');
        }
        if (!ctype_digit($timestamp) || abs(time() - (int) $timestamp) > $toleranceSeconds) {
            throw new WebhookVerificationException('The webhook is too old.');
        }
        $key = base64_decode(str_starts_with($secret, 'whsec_') ? substr($secret, 6) : $secret, true);
        // An empty key would accept a signature anyone can compute.
        if ($key === false || $key === '') {
            throw new WebhookVerificationException('The webhook secret is not valid.');
        }
        $expected = base64_encode(hash_hmac('sha256', $id . '.' . $timestamp . '.' . $body, $key, true));
        foreach (explode(' ', $signatures) as $signature) {
            [$version, $value] = array_pad(explode(',', $signature, 2), 2, '');
            if ($version === 'v1' && hash_equals($expected, $value)) {
                $event = json_decode($body, true);
                if (!is_array($event)) {
                    throw new WebhookVerificationException('The webhook body is not valid JSON.');
                }
                return $event;
            }
        }
        throw new WebhookVerificationException("The webhook's signature does not match.");
    }
}
