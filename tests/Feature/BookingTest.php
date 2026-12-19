<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UC1 – Rezervacija mesta na treningu (referentni slučaj upotrebe).
 */
class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_book_a_spot_in_future_session(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->create(['capacity' => 10]);

        // Act
        $response = $this->actingAs($member)->post(route('bookings.store'), [
            'training_session_id' => $session->id,
        ]);

        // Assert
        $response->assertRedirect(route('bookings.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('bookings', [
            'user_id' => $member->id,
            'training_session_id' => $session->id,
            'status' => Booking::STATUS_ACTIVE,
        ]);
    }

    public function test_member_cannot_book_full_session(): void
    {
        // Arrange
        $session = TrainingSession::factory()->create(['capacity' => 2]);
        Booking::factory()->count(2)->create(['training_session_id' => $session->id]);
        $member = User::factory()->create();

        // Act
        $response = $this->actingAs($member)->post(route('bookings.store'), [
            'training_session_id' => $session->id,
        ]);

        // Assert
        $response->assertSessionHas('error', 'Termin je popunjen, nema slobodnih mesta.');
        $this->assertDatabaseMissing('bookings', ['user_id' => $member->id]);
    }

    public function test_cancelled_bookings_do_not_take_spots(): void
    {
        // Arrange
        $session = TrainingSession::factory()->create(['capacity' => 1]);
        Booking::factory()->cancelled()->create(['training_session_id' => $session->id]);
        $member = User::factory()->create();

        // Act
        $response = $this->actingAs($member)->post(route('bookings.store'), [
            'training_session_id' => $session->id,
        ]);

        // Assert
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('bookings', ['user_id' => $member->id, 'status' => Booking::STATUS_ACTIVE]);
    }

    public function test_member_cannot_book_same_session_twice(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->create();
        Booking::factory()->create(['user_id' => $member->id, 'training_session_id' => $session->id]);

        // Act
        $response = $this->actingAs($member)->post(route('bookings.store'), [
            'training_session_id' => $session->id,
        ]);

        // Assert
        $response->assertSessionHas('error', 'Već imate rezervaciju za ovaj termin.');
        $this->assertSame(1, Booking::where('user_id', $member->id)->count());
    }

    public function test_member_cannot_book_session_that_already_started(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->startingInMinutes(-30)->create();

        // Act
        $response = $this->actingAs($member)->post(route('bookings.store'), [
            'training_session_id' => $session->id,
        ]);

        // Assert
        $response->assertSessionHas('error', 'Termin je već počeo ili je prošao, rezervacija nije moguća.');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_trainer_cannot_make_a_booking(): void
    {
        // Arrange
        $trainer = User::factory()->trainer()->create();
        $session = TrainingSession::factory()->create();

        // Act
        $response = $this->actingAs($trainer)->post(route('bookings.store'), [
            'training_session_id' => $session->id,
        ]);

        // Assert
        $response->assertForbidden();
    }

    public function test_confirmation_screen_shows_session_summary(): void
    {
        // Arrange
        $member = User::factory()->create();
        $session = TrainingSession::factory()->create();

        // Act
        $response = $this->actingAs($member)->get(route('bookings.create', ['training_session' => $session->id]));

        // Assert
        $response->assertOk();
        $response->assertSee('Potvrda rezervacije');
        $response->assertSee($session->trainingType->name);
    }
}
