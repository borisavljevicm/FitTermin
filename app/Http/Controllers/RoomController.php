<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomStoreRequest;
use App\Http\Requests\RoomUpdateRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): Response
    {
        $rooms = Room::all();

        return view('room.index', [
            'rooms' => $rooms,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('room.create');
    }

    public function store(RoomStoreRequest $request): Response
    {
        $room = Room::create($request->validated());

        $request->session()->flash('room.id', $room->id);

        return redirect()->route('rooms.index');
    }

    public function show(Request $request, Room $room): Response
    {
        return view('room.show', [
            'room' => $room,
        ]);
    }

    public function edit(Request $request, Room $room): Response
    {
        return view('room.edit', [
            'room' => $room,
        ]);
    }

    public function update(RoomUpdateRequest $request, Room $room): Response
    {
        $room->update($request->validated());

        $request->session()->flash('room.id', $room->id);

        return redirect()->route('rooms.index');
    }

    public function destroy(Request $request, Room $room): Response
    {
        $room->delete();

        return redirect()->route('rooms.index');
    }
}
