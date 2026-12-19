<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\TrainingSessionController;
use App\Http\Requests\TrainingSessionStoreRequest;
use App\Http\Requests\TrainingSessionUpdateRequest;
use App\Models\Room;
use App\Models\Trainer;
use App\Models\TrainingSession;
use App\Models\TrainingType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see TrainingSessionController
 */
final class TrainingSessionControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $trainingSessions = TrainingSession::factory()->count(3)->create();

        $response = $this->get(route('training-sessions.index'));

        $response->assertOk();
        $response->assertViewIs('trainingSession.index');
        $response->assertViewHas('trainingSessions', $trainingSessions);
    }

    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('training-sessions.create'));

        $response->assertOk();
        $response->assertViewIs('trainingSession.create');
    }

    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            TrainingSessionController::class,
            'store',
            TrainingSessionStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $training_type = TrainingType::factory()->create();
        $room = Room::factory()->create();
        $trainer = Trainer::factory()->create();
        $starts_at = Carbon::parse(fake()->dateTime());
        $ends_at = Carbon::parse(fake()->dateTime());
        $capacity = fake()->randomNumber();

        $response = $this->post(route('training-sessions.store'), [
            'training_type_id' => $training_type->id,
            'room_id' => $room->id,
            'trainer_id' => $trainer->id,
            'starts_at' => $starts_at->toDateTimeString(),
            'ends_at' => $ends_at->toDateTimeString(),
            'capacity' => $capacity,
        ]);

        $trainingSessions = TrainingSession::query()
            ->where('training_type_id', $training_type->id)
            ->where('room_id', $room->id)
            ->where('trainer_id', $trainer->id)
            ->where('starts_at', $starts_at)
            ->where('ends_at', $ends_at)
            ->where('capacity', $capacity)
            ->get();
        $this->assertCount(1, $trainingSessions);
        $trainingSession = $trainingSessions->first();

        $response->assertRedirect(route('trainingSessions.index'));
        $response->assertSessionHas('trainingSession.id', $trainingSession->id);
    }

    #[Test]
    public function show_displays_view(): void
    {
        $trainingSession = TrainingSession::factory()->create();

        $response = $this->get(route('training-sessions.show', $trainingSession));

        $response->assertOk();
        $response->assertViewIs('trainingSession.show');
        $response->assertViewHas('trainingSession', $trainingSession);
    }

    #[Test]
    public function edit_displays_view(): void
    {
        $trainingSession = TrainingSession::factory()->create();

        $response = $this->get(route('training-sessions.edit', $trainingSession));

        $response->assertOk();
        $response->assertViewIs('trainingSession.edit');
        $response->assertViewHas('trainingSession', $trainingSession);
    }

    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            TrainingSessionController::class,
            'update',
            TrainingSessionUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $trainingSession = TrainingSession::factory()->create();
        $training_type = TrainingType::factory()->create();
        $room = Room::factory()->create();
        $trainer = Trainer::factory()->create();
        $starts_at = Carbon::parse(fake()->dateTime());
        $ends_at = Carbon::parse(fake()->dateTime());
        $capacity = fake()->randomNumber();

        $response = $this->put(route('training-sessions.update', $trainingSession), [
            'training_type_id' => $training_type->id,
            'room_id' => $room->id,
            'trainer_id' => $trainer->id,
            'starts_at' => $starts_at->toDateTimeString(),
            'ends_at' => $ends_at->toDateTimeString(),
            'capacity' => $capacity,
        ]);

        $trainingSession->refresh();

        $response->assertRedirect(route('trainingSessions.index'));
        $response->assertSessionHas('trainingSession.id', $trainingSession->id);

        $this->assertEquals($training_type->id, $trainingSession->training_type_id);
        $this->assertEquals($room->id, $trainingSession->room_id);
        $this->assertEquals($trainer->id, $trainingSession->trainer_id);
        $this->assertEquals($starts_at, $trainingSession->starts_at);
        $this->assertEquals($ends_at, $trainingSession->ends_at);
        $this->assertEquals($capacity, $trainingSession->capacity);
    }

    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $trainingSession = TrainingSession::factory()->create();

        $response = $this->delete(route('training-sessions.destroy', $trainingSession));

        $response->assertRedirect(route('trainingSessions.index'));

        $this->assertModelMissing($trainingSession);
    }
}
