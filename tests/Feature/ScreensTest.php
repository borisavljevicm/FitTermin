<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Svi ekrani se uspešno prikazuju nad demo podacima iz seedera.
 */
class ScreensTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Demo podaci iz DatabaseSeeder-a (korisnici, sale, termini, rezervacije)
        $this->seed();
    }

    public function test_member_screens_render(): void
    {
        // Arrange
        $member = User::where('email', 'milica@fittermin.test')->first();
        $session = TrainingSession::where('starts_at', '>', now())->first();
        $booking = Booking::where('user_id', $member->id)->first();

        // Act & Assert
        $this->actingAs($member);
        $this->get(route('training-sessions.index'))->assertOk()->assertSee('Raspored treninga');
        $this->get(route('training-sessions.show', $session))->assertOk()->assertSee('Detalji termina');
        $this->get(route('bookings.index'))->assertOk()->assertSee('Moje rezervacije');
        $this->get(route('bookings.show', $booking))->assertOk();
    }

    public function test_full_session_is_marked_in_schedule(): void
    {
        // Arrange
        $member = User::where('email', 'nikola@fittermin.test')->first();

        // Act
        $response = $this->actingAs($member)->get(route('training-sessions.index'));

        // Assert
        $response->assertSee('Popunjeno');
    }

    public function test_trainer_screens_render(): void
    {
        // Arrange
        $trainer = User::where('email', 'jelena@fittermin.test')->first();
        $pastSession = TrainingSession::where('starts_at', '<', now())->has('bookings')->first();
        $booking = $pastSession->bookings()->first();

        // Act & Assert
        $this->actingAs($trainer);
        $this->get(route('training-sessions.index', ['past' => 1]))->assertOk()->assertSee('Prošli termini (7 dana)');
        $this->get(route('training-sessions.show', $pastSession))->assertOk()->assertSee('Rezervacije');
        $this->get(route('training-sessions.edit', $pastSession))->assertOk();
        $this->get(route('bookings.index'))->assertOk()->assertSee('Sve rezervacije');
        $this->get(route('bookings.edit', $booking))->assertOk();
        $this->get(route('rooms.index'))->assertOk();
        $this->get(route('rooms.show', Room::first()))->assertOk();
        $this->get(route('rooms.create'))->assertOk();
        $this->get(route('rooms.edit', Room::first()))->assertOk();
        $this->get(route('training-types.index'))->assertOk();
        $this->get(route('training-types.show', TrainingType::first()))->assertOk();
        $this->get(route('training-types.create'))->assertOk();
        $this->get(route('training-types.edit', TrainingType::first()))->assertOk();
    }
}
