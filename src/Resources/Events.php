<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Events
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List events.
     *
     * @param array{limit?: int, cursor?: string, type?: 'order.created'|'order.updated'|'order.overdue'|'order_intake.updated'|'product.created'|'product.updated'|'product.deleted'|'product.stock_changed'|'table_bill.opened'|'table_bill.updated'|'table_bill.closed'|'table_reservation.created'|'table_reservation.updated'|'booking.created'|'booking.updated'|'class_session.created'|'class_session.updated'|'enrollment.created'|'enrollment.updated'|'enrollment.waitlist_offered'|'membership.created'|'membership.updated'|'membership.payment_due'|'membership.payment_paid'|'membership.expired'|'membership.plan_change_requested'|'membership.renewal_requested'|'check_in.created'|'work_order.created'|'work_order.updated'|'asset.created'|'asset.updated'|'service.created'|'service.updated'|'professional.created'|'professional.updated'|'block.created'|'block.deleted'|'customer.created'|'customer.updated'|'record.completed'|'conversation.handoff_requested'|'conversation.resolved'|'message.received'|'survey.responded'|'payment.created'|'payment.paid'|'payment.failed'|'payment.expired'|'payment.canceled'|'payment.refunded'|'payment.review_required'|'payment.disputed'|'invoice.issued'|'credit_note.issued'} $query
     * @return array<string, mixed> The `EventList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/events', $query);
    }
}
