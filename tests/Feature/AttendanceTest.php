<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UC3 – Evidentiranje prisustva.
 */
class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_trainer_can_record_attendance_after_session_started(): void
    {
        // Arrange
        $trainer = User::factory()->trainer()->create();
        $session = TrainingSession::factory()->startingInMinutes(-30)->create();
        $booking = Booking::factory()->create(['training_session_id' => $session->id]);

        // Act
        $response = $this->actingAs($trainer)->put(route('bookings.update', $booking), [
            'status' => Booking::STATUS_ATTENDED,
        ]);

        // Assert
        $response->assertSessionHas('success', 'Prisustvo je evidentirano.');
        $this->assertSame(Booking::STATUS_ATTENDED, $booking->fresh()->status);
    }

    public function test_trainer_cannot_record_attendance_before_session_starts(): void
    {
        // Arrange
        $trainer = User::factory()->trainer()->create();
        $session = TrainingSession::factory()->startingInMinutes(60)->create();
        $booking = Booking::factory()->create(['training_session_id' => $session->id]);

        // Act
        $response = $this->actingAs($trainer)->put(route('bookings.update', $booking), [
            'status' => Booking::STATUS_NO_SHOW,
        ]);

        // Assert
        $response->assertSessionHas('error', 'Termin još nije počeo, prisustvo se ne može evidentirati.');
        $this->assertSame(Booking::STATUS_ACTIVE, $booking->fresh()->status);
    }

    public function test_member_cannot_record_attendance(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->startingInMinutes(-30)->create();
        $booking = Booking::factory()->create(['user_id' => $member->id, 'training_session_id' => $session->id]);

        // Act
        $response = $this->actingAs($member)->put(route('bookings.update', $booking), [
            'status' => Booking::STATUS_ATTENDED,
        ]);

        // Assert
        $response->assertForbidden();
    }
}
