<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UC2 – Otkazivanje rezervacije.
 */
class CancelBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_cancel_own_booking_more_than_two_hours_before_start(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->startingInMinutes(180)->create();
        $booking = Booking::factory()->create(['user_id' => $member->id, 'training_session_id' => $session->id]);

        // Act
        $response = $this->actingAs($member)->patch(route('bookings.cancel', $booking));

        // Assert
        $response->assertSessionHas('success', 'Rezervacija je otkazana.');
        $booking->refresh();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->status);
        $this->assertNotNull($booking->cancelled_at);
    }

    public function test_member_cannot_cancel_less_than_two_hours_before_start(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->startingInMinutes(90)->create();
        $booking = Booking::factory()->create(['user_id' => $member->id, 'training_session_id' => $session->id]);

        // Act
        $response = $this->actingAs($member)->patch(route('bookings.cancel', $booking));

        // Assert
        $response->assertSessionHas('error', 'Otkazivanje je moguće najkasnije 2 sata pre početka termina.');
        $this->assertSame(Booking::STATUS_ACTIVE, $booking->fresh()->status);
    }

    public function test_member_cannot_cancel_someone_elses_booking(): void
    {
        // Arrange
        $owner = User::factory()->create();
        $otherMember = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $owner->id]);

        // Act
        $response = $this->actingAs($otherMember)->patch(route('bookings.cancel', $booking));

        // Assert
        $response->assertForbidden();
        $this->assertSame(Booking::STATUS_ACTIVE, $booking->fresh()->status);
    }
}
