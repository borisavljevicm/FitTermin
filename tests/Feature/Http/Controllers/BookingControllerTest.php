<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\BookingController;
use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateRequest;
use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see BookingController
 */
final class BookingControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $bookings = Booking::factory()->count(3)->create();

        $response = $this->get(route('bookings.index'));

        $response->assertOk();
        $response->assertViewIs('booking.index');
        $response->assertViewHas('bookings', $bookings);
    }

    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('bookings.create'));

        $response->assertOk();
        $response->assertViewIs('booking.create');
    }

    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            BookingController::class,
            'store',
            BookingStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $user = User::factory()->create();
        $training_session = TrainingSession::factory()->create();
        $status = fake()->randomElement(/** enum_attributes **/);

        $response = $this->post(route('bookings.store'), [
            'user_id' => $user->id,
            'training_session_id' => $training_session->id,
            'status' => $status,
        ]);

        $bookings = Booking::query()
            ->where('user_id', $user->id)
            ->where('training_session_id', $training_session->id)
            ->where('status', $status)
            ->get();
        $this->assertCount(1, $bookings);
        $booking = $bookings->first();

        $response->assertRedirect(route('bookings.index'));
        $response->assertSessionHas('booking.id', $booking->id);
    }

    #[Test]
    public function show_displays_view(): void
    {
        $booking = Booking::factory()->create();

        $response = $this->get(route('bookings.show', $booking));

        $response->assertOk();
        $response->assertViewIs('booking.show');
        $response->assertViewHas('booking', $booking);
    }

    #[Test]
    public function edit_displays_view(): void
    {
        $booking = Booking::factory()->create();

        $response = $this->get(route('bookings.edit', $booking));

        $response->assertOk();
        $response->assertViewIs('booking.edit');
        $response->assertViewHas('booking', $booking);
    }

    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            BookingController::class,
            'update',
            BookingUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $booking = Booking::factory()->create();
        $user = User::factory()->create();
        $training_session = TrainingSession::factory()->create();
        $status = fake()->randomElement(/** enum_attributes **/);

        $response = $this->put(route('bookings.update', $booking), [
            'user_id' => $user->id,
            'training_session_id' => $training_session->id,
            'status' => $status,
        ]);

        $booking->refresh();

        $response->assertRedirect(route('bookings.index'));
        $response->assertSessionHas('booking.id', $booking->id);

        $this->assertEquals($user->id, $booking->user_id);
        $this->assertEquals($training_session->id, $booking->training_session_id);
        $this->assertEquals($status, $booking->status);
    }

    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $booking = Booking::factory()->create();

        $response = $this->delete(route('bookings.destroy', $booking));

        $response->assertRedirect(route('bookings.index'));

        $this->assertModelMissing($booking);
    }
}
