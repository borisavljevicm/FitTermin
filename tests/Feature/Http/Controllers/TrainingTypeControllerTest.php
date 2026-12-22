<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TrainingTypeController – upravljanje tipovima treninga (samo trener).
 */
class TrainingTypeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_trainer_training_type_screens_render(): void
    {
        // Arrange – demo podaci iz DatabaseSeeder-a
        $this->seed();
        $trainer = User::where('email', 'jelena@fittermin.test')->first();

        // Act & Assert
        $this->actingAs($trainer);
        $this->get(route('training-types.index'))->assertOk();
        $this->get(route('training-types.show', TrainingType::first()))->assertOk();
        $this->get(route('training-types.create'))->assertOk();
        $this->get(route('training-types.edit', TrainingType::first()))->assertOk();
    }
}
