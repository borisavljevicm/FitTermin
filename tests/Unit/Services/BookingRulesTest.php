<?php

namespace Tests\Unit\Services;

use App\Models\Booking;
use App\Services\BookingRules;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

/**
 * Unit testovi poslovnih pravila (R1, R2, R4, R5). Ne koriste bazu.
 */
class BookingRulesTest extends TestCase
{
    public function test_available_spots_is_capacity_minus_booked(): void
    {
        // Arrange
        $capacity = 10;
        $booked = 7;

        // Act
        $available = BookingRules::availableSpots($capacity, $booked);

        // Assert
        $this->assertSame(3, $available);
    }

    public function test_session_is_full_when_no_spots_are_left(): void
    {
        // Arrange
        $capacity = 5;

        // Act
        $fullWhenAllBooked = BookingRules::isFull($capacity, 5);
        $fullWhenOneLeft = BookingRules::isFull($capacity, 4);

        // Assert
        $this->assertTrue($fullWhenAllBooked);
        $this->assertFalse($fullWhenOneLeft);
    }

    public function test_only_future_session_can_be_booked(): void
    {
        // Arrange
        $now = Carbon::parse('2027-01-10 12:00');

        // Act
        $future = BookingRules::canBeBooked(Carbon::parse('2027-01-10 12:01'), $now);
        $startingNow = BookingRules::canBeBooked(Carbon::parse('2027-01-10 12:00'), $now);
        $past = BookingRules::canBeBooked(Carbon::parse('2027-01-09 18:00'), $now);

        // Assert
        $this->assertTrue($future);
        $this->assertFalse($startingNow);
        $this->assertFalse($past);
    }

    public function test_active_booking_can_be_cancelled_exactly_two_hours_before_start(): void
    {
        // Arrange
        $startsAt = Carbon::parse('2027-01-10 18:00');
        $now = Carbon::parse('2027-01-10 16:00');

        // Act
        $result = BookingRules::canBeCancelled(Booking::STATUS_ACTIVE, $startsAt, $now);

        // Assert
        $this->assertTrue($result);
    }

    public function test_booking_cannot_be_cancelled_less_than_two_hours_before_start(): void
    {
        // Arrange
        $startsAt = Carbon::parse('2027-01-10 18:00');
        $now = Carbon::parse('2027-01-10 16:01');

        // Act
        $result = BookingRules::canBeCancelled(Booking::STATUS_ACTIVE, $startsAt, $now);

        // Assert
        $this->assertFalse($result);
    }

    public function test_cancelled_booking_cannot_be_cancelled_again(): void
    {
        // Arrange
        $startsAt = Carbon::parse('2027-01-12 18:00');
        $now = Carbon::parse('2027-01-10 12:00');

        // Act
        $result = BookingRules::canBeCancelled(Booking::STATUS_CANCELLED, $startsAt, $now);

        // Assert
        $this->assertFalse($result);
    }

    public function test_attendance_can_be_recorded_only_after_session_started_for_active_booking(): void
    {
        // Arrange
        $startsAt = Carbon::parse('2027-01-10 18:00');
        $before = Carbon::parse('2027-01-10 17:59');
        $after = Carbon::parse('2027-01-10 18:30');

        // Act
        $beforeStart = BookingRules::canRecordAttendance(Booking::STATUS_ACTIVE, $startsAt, $before);
        $afterStart = BookingRules::canRecordAttendance(Booking::STATUS_ACTIVE, $startsAt, $after);
        $afterStartCancelled = BookingRules::canRecordAttendance(Booking::STATUS_CANCELLED, $startsAt, $after);

        // Assert
        $this->assertFalse($beforeStart);
        $this->assertTrue($afterStart);
        $this->assertFalse($afterStartCancelled);
    }
}
