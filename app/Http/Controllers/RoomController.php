<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomStoreRequest;
use App\Http\Requests\RoomUpdateRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::withCount('trainingSessions')->orderBy('name')->get();

        return view('room.index', [
            'rooms' => $rooms,
        ]);
    }

    public function create(): View
    {
        return view('room.create');
    }

    public function store(RoomStoreRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return redirect()->route('rooms.index')->with('success', 'Sala je sačuvana.');
    }

    public function show(Room $room): View
    {
        $room->load(['trainingSessions' => fn ($q) => $q->with('trainingType')->orderByDesc('starts_at')->limit(10)]);

        return view('room.show', [
            'room' => $room,
        ]);
    }

    public function edit(Room $room): View
    {
        return view('room.edit', [
            'room' => $room,
        ]);
    }

    public function update(RoomUpdateRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()->route('rooms.index')->with('success', 'Sala je izmenjena.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        // Sala koja ima termine ne sme da se obriše (restrict).
        if ($room->trainingSessions()->exists()) {
            return redirect()->route('rooms.index')
                ->with('error', 'Sala ne može da se obriše jer u njoj postoje termini.');
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Sala je obrisana.');
    }
}
