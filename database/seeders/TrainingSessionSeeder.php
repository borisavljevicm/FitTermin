<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\TrainingSession;
use App\Models\TrainingType;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Termini se računaju relativno u odnosu na trenutno vreme (od −7 do +10 dana),
 * pa seeder uvek daje i prošle i buduće termine.
 */
class TrainingSessionSeeder extends Seeder
{
    /** Kapacitet posebnog, popunjenog termina (BookingSeeder ga popunjava). */
    public const FULL_SESSION_CAPACITY = 5;

    public function run(): void
    {
        $types = TrainingType::orderBy('id')->get();
        $rooms = Room::orderBy('id')->get();
        $trainers = User::where('role', User::ROLE_TRAINER)->orderBy('id')->get();

        // Redovni termini: svaki dan u 9:00 i 18:00.
        $i = 0;
        for ($day = -7; $day <= 10; $day++) {
            foreach ([9, 18] as $hour) {
                $room = $rooms[$i % $rooms->count()];
                $startsAt = today()->addDays($day)->setTime($hour, 0);

                TrainingSession::create([
                    'training_type_id' => $types[$i % $types->count()]->id,
                    'room_id' => $room->id,
                    'trainer_id' => $trainers[$i % $trainers->count()]->id,
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->copy()->addHour(),
                    'capacity' => min(10, $room->capacity),
                ]);
                $i++;
            }
        }

        // Poseban termin: sutra u 7:00, mali kapacitet – biće popunjen (UC1 A1).
        $fullStart = today()->addDay()->setTime(7, 0);
        TrainingSession::create([
            'training_type_id' => $types->firstWhere('name', 'HIIT')->id,
            'room_id' => $rooms->first()->id,
            'trainer_id' => $trainers->first()->id,
            'starts_at' => $fullStart,
            'ends_at' => $fullStart->copy()->addMinutes(45),
            'capacity' => self::FULL_SESSION_CAPACITY,
        ]);

        // Poseban termin: počinje za 90 minuta – otkazivanje više nije moguće (UC2 A1).
        $soonStart = now()->addMinutes(90)->startOfMinute();
        TrainingSession::create([
            'training_type_id' => $types->firstWhere('name', 'Joga')->id,
            'room_id' => $rooms[1]->id,
            'trainer_id' => $trainers->first()->id,
            'starts_at' => $soonStart,
            'ends_at' => $soonStart->copy()->addHour(),
            'capacity' => 10,
        ]);
    }
}
