<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * BookingController – slučajevi upotrebe UC1 (create, store), UC2 (cancel) i UC3 (edit, update).
 */
class BookingControllerTest extends TestCase
{
    use RefreshDatabase;

    // UC1 – Rezervacija mesta na treningu (referentni slučaj upotrebe)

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

    // UC2 – Otkazivanje rezervacije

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

    // UC3 – Evidentiranje prisustva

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

    // Pregled rezervacija

    public function test_member_sees_own_bookings(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a
        $this->seed();
        $member = User::where('email', 'milica@fittermin.test')->first();
        $booking = Booking::where('user_id', $member->id)->first();

        // Act & Assert
        $this->actingAs($member);
        $this->get(route('bookings.index'))->assertOk()->assertSee('Moje rezervacije');
        $this->get(route('bookings.show', $booking))->assertOk();
    }

    public function test_trainer_sees_all_bookings_and_attendance_form(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a
        $this->seed();
        $trainer = User::where('email', 'jelena@fittermin.test')->first();
        $pastSession = TrainingSession::where('starts_at', '<', now())->has('bookings')->first();
        $booking = $pastSession->bookings()->first();

        // Act & Assert
        $this->actingAs($trainer);
        $this->get(route('bookings.index'))->assertOk()->assertSee('Sve rezervacije');
        $this->get(route('bookings.edit', $booking))->assertOk();
    }
}
