<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Booking;
use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * REST API /api/training-sessions.
 */
class TrainingSessionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_collection_with_available_spots(): void
    {
        // Arrange
        $session = TrainingSession::factory()->create(['capacity' => 10]);
        Booking::factory()->count(3)->create(['training_session_id' => $session->id]);
        Booking::factory()->cancelled()->create(['training_session_id' => $session->id]);

        // Act
        $response = $this->getJson('/api/training-sessions');

        // Assert
        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $session->id)
            ->assertJsonPath('data.0.booked_count', 3)
            ->assertJsonPath('data.0.available_spots', 7);
    }

    public function test_show_returns_404_for_missing_session_even_without_accept_header(): void
    {
        // Arrange – baza je prazna

        // Act
        $response = $this->get('/api/training-sessions/999');

        // Assert
        $response->assertNotFound();
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_store_creates_session_and_returns_201(): void
    {
        // Arrange
        $room = Room::factory()->create(['capacity' => 20]);
        $type = TrainingType::factory()->create();
        $trainer = User::factory()->trainer()->create();
        $payload = [
            'training_type_id' => $type->id,
            'room_id' => $room->id,
            'trainer_id' => $trainer->id,
            'starts_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDays(2)->addHour()->format('Y-m-d H:i:s'),
            'capacity' => 15,
        ];

        // Act
        $response = $this->postJson('/api/training-sessions', $payload);

        // Assert
        $response->assertCreated()
            ->assertJsonPath('data.room.name', $room->name)
            ->assertJsonPath('data.available_spots', 15);
        $this->assertDatabaseCount('training_sessions', 1);
    }

    public function test_store_returns_422_when_capacity_exceeds_room_or_trainer_is_member(): void
    {
        // Arrange
        $room = Room::factory()->create(['capacity' => 5]);
        $member = User::factory()->create();
        $payload = [
            'training_type_id' => TrainingType::factory()->create()->id,
            'room_id' => $room->id,
            'trainer_id' => $member->id,
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'capacity' => 6,
        ];

        // Act
        $response = $this->postJson('/api/training-sessions', $payload);

        // Assert
        $response->assertUnprocessable()->assertJsonValidationErrors(['trainer_id', 'capacity']);
    }

    public function test_update_changes_capacity(): void
    {
        // Arrange
        $session = TrainingSession::factory()->create(['capacity' => 10]);
        $payload = [
            'training_type_id' => $session->training_type_id,
            'room_id' => $session->room_id,
            'trainer_id' => $session->trainer_id,
            'starts_at' => $session->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $session->ends_at->format('Y-m-d H:i:s'),
            'capacity' => 12,
        ];

        // Act
        $response = $this->putJson("/api/training-sessions/{$session->id}", $payload);

        // Assert
        $response->assertOk()->assertJsonPath('data.capacity', 12);
    }

    public function test_patch_changes_only_sent_field(): void
    {
        // Arrange
        $room = Room::factory()->create(['capacity' => 20]);
        $session = TrainingSession::factory()->create(['room_id' => $room->id, 'capacity' => 10]);

        // Act – šalje se samo kapacitet
        $response = $this->patchJson("/api/training-sessions/{$session->id}", ['capacity' => 8]);

        // Assert
        $response->assertOk()
            ->assertJsonPath('data.capacity', 8)
            ->assertJsonPath('data.room.id', $room->id);
        $this->assertDatabaseHas('training_sessions', [
            'id' => $session->id,
            'capacity' => 8,
            'room_id' => $room->id,
            'trainer_id' => $session->trainer_id,
        ]);
    }

    public function test_patch_returns_422_when_capacity_exceeds_room(): void
    {
        // Arrange
        $room = Room::factory()->create(['capacity' => 12]);
        $session = TrainingSession::factory()->create(['room_id' => $room->id, 'capacity' => 10]);

        // Act – kapacitet veći od kapaciteta sale (R6)
        $response = $this->patchJson("/api/training-sessions/{$session->id}", ['capacity' => 13]);

        // Assert
        $response->assertUnprocessable()->assertJsonValidationErrors(['capacity']);
        $this->assertDatabaseHas('training_sessions', ['id' => $session->id, 'capacity' => 10]);
    }

    public function test_store_returns_422_when_room_id_is_a_list(): void
    {
        // Arrange – room_id je poslat kao niz umesto broja
        $room = Room::factory()->create(['capacity' => 20]);
        $payload = [
            'training_type_id' => TrainingType::factory()->create()->id,
            'room_id' => [$room->id],
            'trainer_id' => User::factory()->trainer()->create()->id,
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'capacity' => 10,
        ];

        // Act
        $response = $this->postJson('/api/training-sessions', $payload);

        // Assert – greška validacije (422), a ne greška servera (500)
        $response->assertUnprocessable()->assertJsonValidationErrors(['room_id']);
    }

    public function test_store_converts_time_with_timezone_to_local_time(): void
    {
        // Arrange – početak je poslat po UTC-u (oznaka Z)
        $startsAtUtc = now('UTC')->addDays(10)->setTime(16, 0);
        $payload = [
            'training_type_id' => TrainingType::factory()->create()->id,
            'room_id' => Room::factory()->create(['capacity' => 20])->id,
            'trainer_id' => User::factory()->trainer()->create()->id,
            'starts_at' => $startsAtUtc->format('Y-m-d\TH:i:s\Z'),
            'ends_at' => $startsAtUtc->copy()->addHour()->format('Y-m-d\TH:i:s\Z'),
            'capacity' => 10,
        ];

        // Act
        $response = $this->postJson('/api/training-sessions', $payload);

        // Assert – u bazi je isti trenutak, upisan po lokalnom vremenu (Europe/Belgrade)
        $response->assertCreated();
        $this->assertDatabaseHas('training_sessions', [
            'starts_at' => $startsAtUtc->copy()->setTimezone('Europe/Belgrade')->format('Y-m-d H:i:s'),
        ]);
    }

    public function test_patch_returns_422_when_capacity_is_below_booked_count(): void
    {
        // Arrange – termin ima 5 zauzetih mesta
        $session = TrainingSession::factory()->create(['capacity' => 10]);
        Booking::factory()->count(5)->create(['training_session_id' => $session->id]);

        // Act – kapacitet manji od broja zauzetih mesta
        $response = $this->patchJson("/api/training-sessions/{$session->id}", ['capacity' => 4]);

        // Assert
        $response->assertUnprocessable()->assertJsonValidationErrors(['capacity']);
        $this->assertDatabaseHas('training_sessions', ['id' => $session->id, 'capacity' => 10]);
    }

    public function test_destroy_deletes_session_and_its_bookings(): void
    {
        // Arrange
        $session = TrainingSession::factory()->create();
        Booking::factory()->create(['training_session_id' => $session->id]);

        // Act
        $response = $this->deleteJson("/api/training-sessions/{$session->id}");

        // Assert
        $response->assertNoContent();
        $this->assertDatabaseCount('training_sessions', 0);
        $this->assertDatabaseCount('bookings', 0);
    }
}
