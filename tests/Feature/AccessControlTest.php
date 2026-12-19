<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Prava pristupa po ulogama i upravljanje salama.
 */
class AccessControlTest extends TestCase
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

    public function test_member_sees_schedule_but_cannot_manage_rooms(): void
    {
        // Arrange
        $member = User::factory()->create();

        // Act
        $schedule = $this->actingAs($member)->get(route('training-sessions.index'));
        $rooms = $this->actingAs($member)->get(route('rooms.index'));

        // Assert
        $schedule->assertOk();
        $rooms->assertForbidden();
    }

    public function test_trainer_can_create_room(): void
    {
        // Arrange
        $trainer = User::factory()->trainer()->create();

        // Act
        $response = $this->actingAs($trainer)->post(route('rooms.store'), [
            'name' => 'Mala sala',
            'capacity' => 8,
        ]);

        // Assert
        $response->assertRedirect(route('rooms.index'));
        $this->assertDatabaseHas('rooms', ['name' => 'Mala sala', 'capacity' => 8]);
    }

    public function test_room_with_sessions_cannot_be_deleted(): void
    {
        // Arrange
        $trainer = User::factory()->trainer()->create();
        $session = TrainingSession::factory()->create();

        // Act
        $response = $this->actingAs($trainer)->delete(route('rooms.destroy', $session->room));

        // Assert
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('rooms', ['id' => $session->room_id]);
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

    public function test_registration_cannot_set_trainer_role(): void
    {
        // Arrange
        $data = [
            'name' => 'Haker',
            'email' => 'haker@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'trainer',
        ];

        // Act
        $this->post(route('register'), $data);

        // Assert
        $this->assertSame(User::ROLE_MEMBER, User::where('email', 'haker@example.com')->first()->role);
    }
}
