<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Resources;

use Wonkka\HttpClient;

final class Bookings
{
    public function __construct(private HttpClient $http)
    {
    }

    /**
     * List bookings.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, status?: 'pending_payment'|'confirmed'|'completed'|'canceled'|'expired', starts_after?: string, starts_before?: string, updated_after?: string, customer_id?: string, professional_id?: string, service_id?: string, sort?: 'created_at'|'starts_at'} $query
     * @return array<string, mixed> The `BookingList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function list(array $query = []): array
    {
        return $this->http->request('GET', '/bookings', $query);
    }

    /**
     * Retrieve a booking.
     *
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieve(string $id): array
    {
        return $this->http->request('GET', '/bookings/' . HttpClient::pathId($id));
    }

    /**
     * Create a booking.
     *
     * @param array<string, mixed> $body The `BookingCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function create(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/bookings', $query, $body);
    }

    /**
     * Cancel a booking.
     *
     * @param array<string, mixed> $body The `BookingCancel` object.
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function cancel(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/cancel', [], $body);
    }

    /**
     * Create several bookings.
     *
     * @param array<string, mixed> $body The `BookingGroupCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `BookingGroup` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createGroup(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/booking-groups', $query, $body);
    }

    /**
     * Preview repeating a booking.
     *
     * @param array<string, mixed> $body The `BookingRepeatPreviewCreate` object.
     * @return array<string, mixed> The `BookingRepeatPreview` object.
     * @throws \Wonkka\WonkkaException
     */
    public function previewRepeat(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/repeat/preview', [], $body);
    }

    /**
     * Repeat a booking.
     *
     * @param array<string, mixed> $body The `BookingRepeatCreate` object.
     * @return array<string, mixed> The `BookingRepeat` object.
     * @throws \Wonkka\WonkkaException
     */
    public function repeat(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/repeat', [], $body);
    }

    /**
     * Reschedule a booking.
     *
     * @param array<string, mixed> $body The `BookingReschedule` object.
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function reschedule(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/reschedule', [], $body);
    }

    /**
     * Retrieve how long a rental can be kept.
     *
     * @return array<string, mixed> The `RentalExtension` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveRentalExtension(string $id): array
    {
        return $this->http->request('GET', '/bookings/' . HttpClient::pathId($id) . '/extension');
    }

    /**
     * Extend a rental.
     *
     * @param array<string, mixed> $body The `RentalExtend` object.
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function extendRental(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/extend', [], $body);
    }

    /**
     * Mark a booking's attendance.
     *
     * @param array<string, mixed> $body The `BookingAttendance` object.
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function markAttendance(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/attendance', [], $body);
    }

    /**
     * Retrieve the booking rules.
     *
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `BookingSettings` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveSettings(array $query = []): array
    {
        return $this->http->request('GET', '/booking-settings', $query);
    }

    /**
     * List blocks.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, ends_after?: string, starts_before?: string, professional_id?: string, resource_id?: string} $query
     * @return array<string, mixed> The `BlockList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listBlocks(array $query = []): array
    {
        return $this->http->request('GET', '/blocks', $query);
    }

    /**
     * Create a block.
     *
     * @param array<string, mixed> $body The `BlockCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `Block` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createBlock(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/blocks', $query, $body);
    }

    /**
     * Delete a block.
     *
     * @param array<string, mixed> $body The `DeleteBlockBody` object.
     * @return array<string, mixed> The `BlockDeleted` object.
     * @throws \Wonkka\WonkkaException
     */
    public function deleteBlock(string $id, array $body): array
    {
        return $this->http->request('POST', '/blocks/' . HttpClient::pathId($id) . '/delete', [], $body);
    }

    /**
     * List hours changes.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string, professional_id?: string} $query
     * @return array<string, mixed> The `HoursChangeList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listHoursChanges(array $query = []): array
    {
        return $this->http->request('GET', '/hours-changes', $query);
    }

    /**
     * Create an hours change.
     *
     * @param array<string, mixed> $body The `HoursChangeCreate` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `HoursChange` object.
     * @throws \Wonkka\WonkkaException
     */
    public function createHoursChange(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/hours-changes', $query, $body);
    }

    /**
     * Delete an hours change.
     *
     * @param array<string, mixed> $body The `DeleteHoursChangeBody` object.
     * @return array<string, mixed> The `HoursChangeDeleted` object.
     * @throws \Wonkka\WonkkaException
     */
    public function deleteHoursChange(string $id, array $body): array
    {
        return $this->http->request('POST', '/hours-changes/' . HttpClient::pathId($id) . '/delete', [], $body);
    }

    /**
     * List services.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `ServiceList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listServices(array $query = []): array
    {
        return $this->http->request('GET', '/services', $query);
    }

    /**
     * Retrieve a service.
     *
     * @return array<string, mixed> The `Service` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveService(string $id): array
    {
        return $this->http->request('GET', '/services/' . HttpClient::pathId($id));
    }

    /**
     * Sync services.
     *
     * @param array<string, mixed> $body The `ServiceSyncRequest` object.
     * @param array{location_id?: string} $query
     * @return array<string, mixed> The `ServiceSync` object.
     * @throws \Wonkka\WonkkaException
     */
    public function syncServices(array $body, array $query = []): array
    {
        return $this->http->request('POST', '/services/batch', $query, $body);
    }

    /**
     * Retrieve a service's free times.
     *
     * @param array{date?: string, date_from?: string, date_to?: string, professional_id?: string, stay_units?: int, stay_unit?: 'day'|'night'|'week'|'half_month'|'month'} $query
     * @return array<string, mixed> The `Availability` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveServiceAvailability(string $id, array $query = []): array
    {
        return $this->http->request('GET', '/services/' . HttpClient::pathId($id) . '/availability', $query);
    }

    /**
     * List professionals.
     *
     * @param array{limit?: int, cursor?: string, location_id?: string} $query
     * @return array<string, mixed> The `ProfessionalList` object.
     * @throws \Wonkka\WonkkaException
     */
    public function listProfessionals(array $query = []): array
    {
        return $this->http->request('GET', '/professionals', $query);
    }

    /**
     * Retrieve a professional.
     *
     * @return array<string, mixed> The `Professional` object.
     * @throws \Wonkka\WonkkaException
     */
    public function retrieveProfessional(string $id): array
    {
        return $this->http->request('GET', '/professionals/' . HttpClient::pathId($id));
    }

    /**
     * Record a booking's payment collected elsewhere.
     *
     * @param array<string, mixed> $body The `BookingPayment` object.
     * @return array<string, mixed> The `Booking` object.
     * @throws \Wonkka\WonkkaException
     */
    public function recordPayment(string $id, array $body): array
    {
        return $this->http->request('POST', '/bookings/' . HttpClient::pathId($id) . '/payments', [], $body);
    }
}
