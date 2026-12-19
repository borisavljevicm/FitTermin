<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

/**
 * Ko sme šta da radi sa rezervacijom.
 * Poslovna pravila o vremenu (R2, R4, R5) proveravaju se u kontroleru preko BookingRules.
 */
class BookingPolicy
{
    /** Rezervaciju pravi samo član. */
    public function create(User $user): bool
    {
        return $user->isMember();
    }

    /** Detalje vidi vlasnik rezervacije ili trener. */
    public function view(User $user, Booking $booking): bool
    {
        return $user->isTrainer() || $booking->user_id === $user->id;
    }

    /** Otkazati može samo član koji je vlasnik rezervacije. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isMember() && $booking->user_id === $user->id;
    }

    /** Prisustvo evidentira samo trener. */
    public function update(User $user, Booking $booking): bool
    {
        return $user->isTrainer();
    }

    /** Brisanje pogrešnog zapisa – samo trener. */
    public function delete(User $user, Booking $booking): bool
    {
        return $user->isTrainer();
    }
}
