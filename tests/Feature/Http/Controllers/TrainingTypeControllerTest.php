<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\TrainingTypeController;
use App\Http\Requests\TrainingTypeStoreRequest;
use App\Http\Requests\TrainingTypeUpdateRequest;
use App\Models\TrainingType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see TrainingTypeController
 */
final class TrainingTypeControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $trainingTypes = TrainingType::factory()->count(3)->create();

        $response = $this->get(route('training-types.index'));

        $response->assertOk();
        $response->assertViewIs('trainingType.index');
        $response->assertViewHas('trainingTypes', $trainingTypes);
    }

    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('training-types.create'));

        $response->assertOk();
        $response->assertViewIs('trainingType.create');
    }

    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            TrainingTypeController::class,
            'store',
            TrainingTypeStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $name = fake()->name();

        $response = $this->post(route('training-types.store'), [
            'name' => $name,
        ]);

        $trainingTypes = TrainingType::query()
            ->where('name', $name)
            ->get();
        $this->assertCount(1, $trainingTypes);
        $trainingType = $trainingTypes->first();

        $response->assertRedirect(route('trainingTypes.index'));
        $response->assertSessionHas('trainingType.id', $trainingType->id);
    }

    #[Test]
    public function show_displays_view(): void
    {
        $trainingType = TrainingType::factory()->create();

        $response = $this->get(route('training-types.show', $trainingType));

        $response->assertOk();
        $response->assertViewIs('trainingType.show');
        $response->assertViewHas('trainingType', $trainingType);
    }

    #[Test]
    public function edit_displays_view(): void
    {
        $trainingType = TrainingType::factory()->create();

        $response = $this->get(route('training-types.edit', $trainingType));

        $response->assertOk();
        $response->assertViewIs('trainingType.edit');
        $response->assertViewHas('trainingType', $trainingType);
    }

    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            TrainingTypeController::class,
            'update',
            TrainingTypeUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $trainingType = TrainingType::factory()->create();
        $name = fake()->name();

        $response = $this->put(route('training-types.update', $trainingType), [
            'name' => $name,
        ]);

        $trainingType->refresh();

        $response->assertRedirect(route('trainingTypes.index'));
        $response->assertSessionHas('trainingType.id', $trainingType->id);

        $this->assertEquals($name, $trainingType->name);
    }

    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $trainingType = TrainingType::factory()->create();

        $response = $this->delete(route('training-types.destroy', $trainingType));

        $response->assertRedirect(route('trainingTypes.index'));

        $this->assertModelMissing($trainingType);
    }
}
