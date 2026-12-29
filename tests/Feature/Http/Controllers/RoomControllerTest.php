<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * RoomController – upravljanje salama (samo trener).
 */
class RoomControllerTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_room_capacity_cannot_be_lower_than_its_sessions_capacity(): void
    {
        // Arrange – sala kapaciteta 30 ima termin kapaciteta 10
        $trainer = User::factory()->trainer()->create();
        $session = TrainingSession::factory()->create(['capacity' => 10]);
        $room = $session->room;

        // Act – kapacitet sale se smanjuje na 5 (R6)
        $response = $this->actingAs($trainer)->put(route('rooms.update', $room), [
            'name' => $room->name,
            'capacity' => 5,
        ]);

        // Assert
        $response->assertSessionHasErrors('capacity');
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'capacity' => 30]);
    }

    public function test_trainer_room_screens_render(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a
        $this->seed();
        $trainer = User::where('email', 'jelena@fittermin.test')->first();

        // Act & Assert
        $this->actingAs($trainer);
        $this->get(route('rooms.index'))->assertOk();
        $this->get(route('rooms.show', Room::first()))->assertOk();
        $this->get(route('rooms.create'))->assertOk();
        $this->get(route('rooms.edit', Room::first()))->assertOk();
    }
}
