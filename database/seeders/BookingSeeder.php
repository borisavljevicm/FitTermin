<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $members = User::where('role', User::ROLE_MEMBER)->orderBy('id')->get();
        $now = now();

        // 1) Popunjen budući termin: svih 5 mesta zauzeto.
        $fullSession = TrainingSession::where('capacity', TrainingSessionSeeder::FULL_SESSION_CAPACITY)
            ->where('starts_at', '>', $now)
            ->first();
        foreach ($members->take($fullSession->capacity) as $member) {
            $this->book($member, $fullSession, Booking::STATUS_ACTIVE);
        }

        // 2) Termin koji počinje za manje od 2 h: Milica ima aktivnu rezervaciju (ne može da je otkaže).
        $soonSession = TrainingSession::whereBetween('starts_at', [$now, $now->copy()->addHours(2)])
            ->orderBy('starts_at')
            ->first();
        $this->book($members[0], $soonSession, Booking::STATUS_ACTIVE);

        $otherSessions = TrainingSession::whereNotIn('id', [$fullSession->id, $soonSession->id])
            ->orderBy('starts_at')
            ->get();

        foreach ($otherSessions as $index => $session) {
            if ($session->starts_at->lessThanOrEqualTo($now)) {
                // 3) Prošli termini: rezervacije u svim stanjima
                //    ("active" ostaje za demonstraciju evidentiranja prisustva – UC3).
                $statuses = [Booking::STATUS_ATTENDED, Booking::STATUS_NO_SHOW, Booking::STATUS_CANCELLED, Booking::STATUS_ACTIVE];
            } else {
                // 4) Budući termini: dve aktivne i jedna otkazana rezervacija.
                $statuses = [Booking::STATUS_ACTIVE, Booking::STATUS_ACTIVE, Booking::STATUS_CANCELLED];
            }

            foreach ($statuses as $k => $status) {
                $member = $members[($index + $k) % $members->count()];
                $this->book($member, $session, $status);
            }
        }
    }

    private function book(User $member, TrainingSession $session, string $status): void
    {
        Booking::create([
            'user_id' => $member->id,
            'training_session_id' => $session->id,
            'status' => $status,
            'cancelled_at' => $status === Booking::STATUS_CANCELLED
                ? $session->starts_at->copy()->subDay()
                : null,
        ]);
    }
}
