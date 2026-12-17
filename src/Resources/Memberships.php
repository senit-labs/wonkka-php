<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Memberships
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List membership plans.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `MembershipPlanList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listPlans(array $query = []): array
    {
        return $this->http->request('GET', '/membership-plans', $query);
    }

    /**
     * List memberships.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'active'|'past_due'|'paused'|'canceled'|'expired', customer_id?: string} $query
     * @return array<string, mixed> The `MembershipList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/memberships', $query);
    }

    /**
     * Retrieve a membership.
     *
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/memberships/' . HttpClient::pathId($id));
    }

    /**
     * Create a membership.
     *
     * @param array<string, mixed> $body The `MembershipCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function create(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/memberships', $query, $body);
    }

    /**
     * Cancel a membership.
     *
     * @param array<string, mixed> $body The `MembershipCancel` object.
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancel(string $id, array $body): array
    {
        return $this->http->request('POST', '/memberships/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Pause a membership.
     *
     * @param array<string, mixed> $body The `MembershipPause` object.
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function pause(string $id, array $body): array
    {
        return $this->http->request('POST', '/memberships/' . HttpClient::pathId($id) . '/pause', [], $body);
    }

    /**
     * Resume a membership.
     *
     * @param array<string, mixed> $body The `ResumeMembershipBody` object.
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function resume(string $id, array $body): array
    {
        return $this->http->request('POST', '/memberships/' . HttpClient::pathId($id) . '/resume', [], $body);
    }

    /**
     * Renew a membership.
     *
     * @param array<string, mixed> $body The `MembershipRenew` object.
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function renew(string $id, array $body): array
    {
        return $this->http->request('POST', '/memberships/' . HttpClient::pathId($id) . '/renew', [], $body);
    }

    /**
     * Set a member's schedule.
     *
     * @param array<string, mixed> $body The `MembershipSchedule` object.
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function setSchedule(string $id, array $body): array
    {
        return $this->http->request('PUT', '/memberships/' . HttpClient::pathId($id) . '/schedule', [], $body);
    }

    /**
     * Set the uses of a benefit.
     *
     * @param array<string, mixed> $body The `MembershipBenefitAdjust` object.
     * @return array<string, mixed> The `Membership` object.
     * @throws \Wonkka\WonkkaException
     */
    public function adjustBenefit(string $id, array $body): array
    {
        return $this->http->request('POST', '/memberships/' . HttpClient::pathId($id) . '/benefit-usage', [], $body);
    }

    /**
     * List membership coupons.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `MembershipCouponList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listCoupons(array $query = []): array
    {
        return $this->http->request('GET', '/membership-coupons', $query);
    }

    /**
     * Retrieve a member's coupon.
     *
     * @return array<string, mixed> The `MembershipCouponState` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveCoupon(string $id): array
    {
        return $this->http->request('GET', '/memberships/' . HttpClient::pathId($id) . '/coupon');
    }

    /**
     * Preview a member's coupon.
     *
     * @param array<string, mixed> $body The `MembershipCouponPreviewRequest` object.
     * @return array<string, mixed> The `MembershipCouponPreview` object.
     * @throws \Wonkka\WonkkaException
     */
    public function previewCoupon(string $id, array $body): array
    {
        return $this->http->request('POST', '/memberships/' . HttpClient::pathId($id) . '/coupon/preview', [], $body);
    }

    /**
     * Set a member's coupon.
     *
     * @param array<string, mixed> $body The `MembershipCouponSet` object.
     * @return array<string, mixed> The `MembershipCouponState` object.
     * @throws \Wonkka\WonkkaException
     */
    public function setCoupon(string $id, array $body): array
    {
        return $this->http->request('PUT', '/memberships/' . HttpClient::pathId($id) . '/coupon', [], $body);
    }
}
