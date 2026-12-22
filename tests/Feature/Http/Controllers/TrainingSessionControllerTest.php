<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TrainingSessionController – raspored, detalji termina i upravljanje terminima.
 */
class TrainingSessionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        // Arrange – nema prijavljenog korisnika

        // Act
        $response = $this->get(route('training-sessions.index'));

        // Assert
        $response->assertRedirect(route('login'));
    }

    public function test_trainer_create_session_route_is_not_caught_by_show(): void
    {
        // Arrange
        $trainer = User::factory()->trainer()->create();
        Room::factory()->create();

        // Act
        $response = $this->actingAs($trainer)->get('/training-sessions/create');

        // Assert
        $response->assertOk();
        $response->assertSee('Novi termin');
    }

    public function test_member_sees_schedule_and_session_details(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a
        $this->seed();
        $member = User::where('email', 'milica@fittermin.test')->first();
        $session = TrainingSession::where('starts_at', '>', now())->first();

        // Act & Assert
        $this->actingAs($member);
        $this->get(route('training-sessions.index'))->assertOk()->assertSee('Raspored treninga');
        $this->get(route('training-sessions.show', $session))->assertOk()->assertSee('Detalji termina');
    }

    public function test_full_session_is_marked_in_schedule(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a (jedan budući termin je popunjen)
        $this->seed();
        $member = User::where('email', 'nikola@fittermin.test')->first();

        // Act
        $response = $this->actingAs($member)->get(route('training-sessions.index'));

        // Assert
        $response->assertSee('Popunjeno');
    }

    public function test_trainer_sees_past_sessions_details_and_edit_form(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a
        $this->seed();
        $trainer = User::where('email', 'jelena@fittermin.test')->first();
        $pastSession = TrainingSession::where('starts_at', '<', now())->has('bookings')->first();

        // Act & Assert
        $this->actingAs($trainer);
        $this->get(route('training-sessions.index', ['past' => 1]))->assertOk()->assertSee('Prošli termini (7 dana)');
        $this->get(route('training-sessions.show', $pastSession))->assertOk()->assertSee('Rezervacije');
        $this->get(route('training-sessions.edit', $pastSession))->assertOk();
    }
}
