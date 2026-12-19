<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingSessionStoreRequest;
use App\Http\Requests\TrainingSessionUpdateRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\TrainingType;
use App\Models\User;
use App\Services\BookingRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingSessionController extends Controller
{
    /**
     * Raspored: budući termini grupisani po danima.
     * Trener može da uključi filter "Prošli termini (7 dana)" (?past=1) zbog evidentiranja prisustva.
     */
    public function index(Request $request): View
    {
        $showPast = $request->user()->isTrainer() && $request->boolean('past');

        $query = TrainingSession::with(['trainingType', 'room', 'trainer'])->withBookedCount();

        if ($showPast) {
            $query->whereBetween('starts_at', [now()->subDays(7), now()])->orderByDesc('starts_at');
        } else {
            $query->where('starts_at', '>', now())->orderBy('starts_at');
        }

        $sessionsByDay = $query->get()->groupBy(fn (TrainingSession $s) => $s->starts_at->format('Y-m-d'));

        return view('trainingSession.index', [
            'sessionsByDay' => $sessionsByDay,
            'showPast' => $showPast,
        ]);
    }

    public function create(): View
    {
        return view('trainingSession.create', $this->formOptions());
    }

    public function store(TrainingSessionStoreRequest $request): RedirectResponse
    {
        $trainingSession = TrainingSession::create($request->validated());

        return redirect()->route('training-sessions.show', $trainingSession)->with('success', 'Termin je sačuvan.');
    }

    /**
     * Detalji termina. Član vidi dugme "Rezerviši" (ako je moguće),
     * a trener listu rezervacija sa evidencijom prisustva (UC3).
     */
    public function show(Request $request, TrainingSession $trainingSession): View
    {
        $user = $request->user();
        $now = now();

        $trainingSession->load(['trainingType', 'room', 'trainer', 'bookings.user'])->loadBookedCount();

        $myBooking = $trainingSession->bookings
            ->where('user_id', $user->id)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->first();

        // Razlog zbog kog član ne može da rezerviše (null = može).
        $bookingBlockedReason = null;
        if (! BookingRules::canBeBooked($trainingSession->starts_at, $now)) {
            $bookingBlockedReason = 'Termin je počeo ili je prošao.';
        } elseif ($myBooking) {
            $bookingBlockedReason = 'Već ste rezervisali ovaj termin.';
        } elseif ($trainingSession->isFull()) {
            $bookingBlockedReason = 'Termin je popunjen.';
        }

        return view('trainingSession.show', [
            'trainingSession' => $trainingSession,
            'myBooking' => $myBooking,
            'bookingBlockedReason' => $bookingBlockedReason,
            'canRecordAttendance' => $trainingSession->starts_at->lessThanOrEqualTo($now),
        ]);
    }

    public function edit(TrainingSession $trainingSession): View
    {
        return view('trainingSession.edit', ['trainingSession' => $trainingSession] + $this->formOptions());
    }

    public function update(TrainingSessionUpdateRequest $request, TrainingSession $trainingSession): RedirectResponse
    {
        $trainingSession->update($request->validated());

        return redirect()->route('training-sessions.show', $trainingSession)->with('success', 'Termin je izmenjen.');
    }

    /**
     * Brisanje termina briše i njegove rezervacije (cascade u bazi).
     */
    public function destroy(TrainingSession $trainingSession): RedirectResponse
    {
        $trainingSession->delete();

        return redirect()->route('training-sessions.index')->with('success', 'Termin je obrisan.');
    }

    /**
     * Podaci za padajuće liste u formi termina.
     */
    private function formOptions(): array
    {
        return [
            'trainingTypes' => TrainingType::orderBy('name')->get(),
            'rooms' => Room::orderBy('name')->get(),
            'trainers' => User::where('role', User::ROLE_TRAINER)->orderBy('name')->get(),
        ];
    }
}
