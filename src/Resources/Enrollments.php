<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Enrollments
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List enrollments.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, class_session_id?: string, status?: 'enrolled'|'waitlisted'|'canceled', customer_id?: string, starts_after?: string, starts_before?: string} $query
     * @return array<string, mixed> The `EnrollmentList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/enrollments', $query);
    }

    /**
     * Retrieve an enrollment.
     *
     * @return array<string, mixed> The `Enrollment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/enrollments/' . HttpClient::pathId($id));
    }

    /**
     * Create an enrollment.
     *
     * @param array<string, mixed> $body The `EnrollmentCreate` object.
     * @return array<string, mixed> The `Enrollment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function create(array $body): array
    {
        return $this->http->request('POST', '/enrollments', [], $body);
    }

    /**
     * Cancel an enrollment.
     *
     * @param array<string, mixed> $body The `EnrollmentCancel` object.
     * @return array<string, mixed> The `Enrollment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancel(string $id, array $body): array
    {
        return $this->http->request('POST', '/enrollments/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Mark attendance.
     *
     * @param array<string, mixed> $body The `EnrollmentAttendance` object.
     * @return array<string, mixed> The `Enrollment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function markAttendance(string $id, array $body): array
    {
        return $this->http->request('POST', '/enrollments/' . HttpClient::pathId($id) . '/attendance', [], $body);
    }

    /**
     * Move an enrollment.
     *
     * @param array<string, mixed> $body The `EnrollmentMove` object.
     * @return array<string, mixed> The `Enrollment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function move(string $id, array $body): array
    {
        return $this->http->request('POST', '/enrollments/' . HttpClient::pathId($id) . '/move', [], $body);
    }

    /**
     * Record an enrollment's payment collected elsewhere.
     *
     * @param array<string, mixed> $body The `EnrollmentPayment` object.
     * @return array<string, mixed> The `Enrollment` object.
     * @throws \Wonkka\WonkkaException
     */
    public function recordPayment(string $id, array $body): array
    {
        return $this->http->request('POST', '/enrollments/' . HttpClient::pathId($id) . '/payments', [], $body);
    }
}
