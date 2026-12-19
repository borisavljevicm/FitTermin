<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $bookings = Booking::all();

        return view('booking.index', [
            'bookings' => $bookings,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('booking.create');
    }

    public function store(BookingStoreRequest $request): Response
    {
        $booking = Booking::create($request->validated());

        $request->session()->flash('booking.id', $booking->id);

        return redirect()->route('bookings.index');
    }

    public function show(Request $request, Booking $booking): Response
    {
        return view('booking.show', [
            'booking' => $booking,
        ]);
    }

    public function edit(Request $request, Booking $booking): Response
    {
        return view('booking.edit', [
            'booking' => $booking,
        ]);
    }

    public function update(BookingUpdateRequest $request, Booking $booking): Response
    {
        $booking->update($request->validated());

        $request->session()->flash('booking.id', $booking->id);

        return redirect()->route('bookings.index');
    }

    public function destroy(Request $request, Booking $booking): Response
    {
        $booking->delete();

        return redirect()->route('bookings.index');
    }
}
