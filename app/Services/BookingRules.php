<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\CarbonInterface;

/**
 * Poslovna pravila rezervacija.
 *
 * Sve metode su "čiste": ne koriste bazu ni fasade, već primaju obične vrednosti
 * i trenutno vreme ($now). Zato se lako proveravaju unit testovima.
 */
class BookingRules
{
    /** Koliko sati pre početka termina član najkasnije može da otkaže rezervaciju (R4). */
    public const CANCELLATION_DEADLINE_HOURS = 2;

    /**
     * R1: broj slobodnih mesta = kapacitet − broj zauzetih (neotkazanih) rezervacija.
     */
    public static function availableSpots(int $capacity, int $bookedCount): int
    {
        return max(0, $capacity - $bookedCount);
    }

    /**
     * R1: termin je popunjen kada nema slobodnih mesta.
     */
    public static function isFull(int $capacity, int $bookedCount): bool
    {
        return self::availableSpots($capacity, $bookedCount) === 0;
    }

    /**
     * R2: rezervisati se može samo termin koji počinje u budućnosti.
     */
    public static function canBeBooked(CarbonInterface $startsAt, CarbonInterface $now): bool
    {
        return $startsAt->greaterThan($now);
    }

    /**
     * R4: član može da otkaže samo aktivnu rezervaciju, najkasnije 2 h pre početka.
     */
    public static function canBeCancelled(string $status, CarbonInterface $startsAt, CarbonInterface $now): bool
    {
        if ($status !== Booking::STATUS_ACTIVE) {
            return false;
        }

        $deadline = $startsAt->copy()->subHours(self::CANCELLATION_DEADLINE_HOURS);

        return $now->lessThanOrEqualTo($deadline);
    }

    /**
     * R5: prisustvo se evidentira samo za aktivnu rezervaciju i tek kada je termin počeo.
     */
    public static function canRecordAttendance(string $status, CarbonInterface $startsAt, CarbonInterface $now): bool
    {
        return $status === Booking::STATUS_ACTIVE && $startsAt->lessThanOrEqualTo($now);
    }
}
