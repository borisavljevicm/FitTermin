<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingStoreRequest;
use App\Http\Requests\BookingUpdateRequest;
use App\Models\Booking;
use App\Models\TrainingSession;
use App\Services\BookingRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Član: "Moje rezervacije". Trener: sve rezervacije.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Booking::with(['trainingSession.trainingType', 'trainingSession.room', 'user'])
            ->join('training_sessions', 'training_sessions.id', '=', 'bookings.training_session_id')
            ->select('bookings.*')
            ->orderByDesc('training_sessions.starts_at');

        if (! $user->isTrainer()) {
            $query->where('bookings.user_id', $user->id);
        }

        return view('booking.index', [
            'bookings' => $query->get(),
            'now' => now(),
        ]);
    }

    /**
     * Ekran "Potvrda rezervacije" (korak UC1).
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', Booking::class);

        $trainingSession = TrainingSession::with(['trainingType', 'room', 'trainer'])
            ->withBookedCount()
            ->findOrFail($request->query('training_session'));

        return view('booking.create', [
            'trainingSession' => $trainingSession,
        ]);
    }

    /**
     * UC1 – Rezervacija mesta na treningu (referentni slučaj upotrebe).
     * Redosled provera: R2 (termin nije počeo), R3 (nema duple rezervacije), R1 (ima mesta).
     */
    public function store(BookingStoreRequest $request): RedirectResponse
    {
        Gate::authorize('create', Booking::class);

        $user = $request->user();
        $trainingSession = TrainingSession::withBookedCount()->findOrFail($request->validated('training_session_id'));

        // A3: termin je počeo ili prošao (R2)
        if (! BookingRules::canBeBooked($trainingSession->starts_at, now())) {
            return back()->with('error', 'Termin je već počeo ili je prošao, rezervacija nije moguća.');
        }

        // A2: član već ima neotkazanu rezervaciju za ovaj termin (R3)
        $alreadyBooked = $trainingSession->bookings()
            ->where('user_id', $user->id)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'Već imate rezervaciju za ovaj termin.');
        }

        // A1: termin je popunjen (R1)
        if ($trainingSession->isFull()) {
            return back()->with('error', 'Termin je popunjen, nema slobodnih mesta.');
        }

        Booking::create([
            'user_id' => $user->id,
            'training_session_id' => $trainingSession->id,
            'status' => Booking::STATUS_ACTIVE,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Rezervacija je uspešno napravljena.');
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['trainingSession.trainingType', 'trainingSession.room', 'trainingSession.trainer', 'user']);

        return view('booking.show', [
            'booking' => $booking,
            'now' => now(),
        ]);
    }

    /**
     * Ekran za evidentiranje prisustva (UC3).
     */
    public function edit(Booking $booking): View
    {
        Gate::authorize('update', $booking);

        $booking->load(['trainingSession.trainingType', 'trainingSession.room', 'user']);

        return view('booking.edit', [
            'booking' => $booking,
        ]);
    }

    /**
     * UC3 – Evidentiranje prisustva (trener).
     */
    public function update(BookingUpdateRequest $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('update', $booking);

        $startsAt = $booking->trainingSession->starts_at;

        // A2: rezervacija nije aktivna
        if (! $booking->isActive()) {
            return back()->with('error', 'Prisustvo se može evidentirati samo za aktivnu rezervaciju.');
        }

        // A1: termin još nije počeo (R5)
        if (! BookingRules::canRecordAttendance($booking->status, $startsAt, now())) {
            return back()->with('error', 'Termin još nije počeo, prisustvo se ne može evidentirati.');
        }

        $booking->update(['status' => $request->validated('status')]);

        return back()->with('success', 'Prisustvo je evidentirano.');
    }

    /**
     * Brisanje pogrešno unete rezervacije (samo trener). Ne koristi se za otkazivanje.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        Gate::authorize('delete', $booking);

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Rezervacija je obrisana.');
    }

    /**
     * UC2 – Otkazivanje rezervacije (član, vlasnik).
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        // A2: rezervacija nije aktivna
        if (! $booking->isActive()) {
            return back()->with('error', 'Rezervacija nije aktivna i ne može se otkazati.');
        }

        // A1: istekao je rok od 2 h pre početka (R4)
        if (! BookingRules::canBeCancelled($booking->status, $booking->trainingSession->starts_at, now())) {
            return back()->with('error', 'Otkazivanje je moguće najkasnije 2 sata pre početka termina.');
        }

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Rezervacija je otkazana.');
    }
}
