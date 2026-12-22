<?php

namespace Tests\Feature\Http\Middleware;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Middleware EnsureUserHasRole (alias "role") – rute samo za trenera vraćaju 403 članu.
 */
class EnsureUserHasRoleTest extends TestCase
{
    use RefreshDatabase;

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
}
