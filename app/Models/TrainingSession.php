<?php

namespace App\Models;

use App\Services\BookingRules;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingSession extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'training_type_id',
        'room_id',
        'trainer_id',
        'starts_at',
        'ends_at',
        'capacity',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'training_type_id' => 'integer',
            'room_id' => 'integer',
            'trainer_id' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function trainingType(): BelongsTo
    {
        return $this->belongsTo(TrainingType::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    /**
     * R1: dodaje kolonu "booked_count" = broj rezervacija koje nisu otkazane.
     */
    public function scopeWithBookedCount(Builder $query): Builder
    {
        return $query->withCount([
            'bookings as booked_count' => fn (Builder $q) => $q->where('status', '!=', Booking::STATUS_CANCELLED),
        ]);
    }

    /**
     * R1: učitava "booked_count" za već učitan termin.
     */
    public function loadBookedCount(): static
    {
        return $this->loadCount([
            'bookings as booked_count' => fn (Builder $q) => $q->where('status', '!=', Booking::STATUS_CANCELLED),
        ]);
    }

    /**
     * Broj zauzetih mesta (koristi booked_count ako je već učitan).
     */
    public function bookedCount(): int
    {
        return $this->booked_count
            ?? $this->bookings()->where('status', '!=', Booking::STATUS_CANCELLED)->count();
    }

    public function availableSpots(): int
    {
        return BookingRules::availableSpots($this->capacity, $this->bookedCount());
    }

    public function isFull(): bool
    {
        return BookingRules::isFull($this->capacity, $this->bookedCount());
    }
}
