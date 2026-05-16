<?php

namespace App\Models;

use App\BookingStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['user_id', 'room_id', 'starts_at', 'ends_at', 'people_count', 'status', 'total_price', 'notes'])]
class Booking extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => BookingStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'booking_options');
    }

    public function getDurationHoursAttribute(): int
    {
        return (int) $this->starts_at->diffInHours($this->ends_at);
    }

    public function getIsActiveAttribute(): bool
    {
        return in_array($this->status, [BookingStatus::Pending, BookingStatus::Approved]);
    }
}
