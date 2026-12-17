<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Conversations
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List conversations.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, state?: 'open'|'resolved', needs_attention?: bool, unread?: bool, customer_id?: string, phone?: string, label_id?: string, query?: string} $query
     * @return array<string, mixed> The `ConversationList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/conversations', $query);
    }

    /**
     * Retrieve a conversation.
     *
     * @return array<string, mixed> The `Conversation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/conversations/' . HttpClient::pathId($id));
    }

    /**
     * List a conversation's messages.
     *
     * @param array{limit?: int, cursor?: string} $query
     * @return array<string, mixed> The `MessageList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listMessages(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/conversations/' . HttpClient::pathId($id) . '/messages', $query);
    }

    /**
     * Send a message.
     *
     * @param array<string, mixed> $body The `MessageSend` object.
     * @return array<string, mixed> The `Message` object.
     * @throws \Wonkka\WonkkaException
     */
    public function sendMessage(string $id, array $body): array
    {
        return $this->http->request('POST', '/conversations/' . HttpClient::pathId($id) . '/messages', [], $body);
    }

    /**
     * Take a conversation.
     *
     * @param array<string, mixed> $body The `HoldConversationBody` object.
     * @return array<string, mixed> The `Conversation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function hold(string $id, array $body): array
    {
        return $this->http->request('POST', '/conversations/' . HttpClient::pathId($id) . '/hold', [], $body);
    }

    /**
     * Give a conversation back.
     *
     * @param array<string, mixed> $body The `ReleaseConversationBody` object.
     * @return array<string, mixed> The `Conversation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function release(string $id, array $body): array
    {
        return $this->http->request('POST', '/conversations/' . HttpClient::pathId($id) . '/release', [], $body);
    }

    /**
     * Resolve a conversation.
     *
     * @param array<string, mixed> $body The `ResolveConversationBody` object.
     * @return array<string, mixed> The `Conversation` object.
     * @throws \Wonkka\WonkkaException
     */
    public function resolve(string $id, array $body): array
    {
        return $this->http->request('POST', '/conversations/' . HttpClient::pathId($id) . '/resolve', [], $body);
    }
}
