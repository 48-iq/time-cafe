<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'price_per_hour', 'capacity'])]
class Room extends Model
{
    use HasFactory;

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('order');
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'room_options')
            ->withPivot('is_required');
    }

    public function requiredOptions(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'room_options')
            ->wherePivot('is_required', true)
            ->withPivot('is_required');
    }

    public function additionalOptions(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'room_options')
            ->wherePivot('is_required', false)
            ->withPivot('is_required');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getFirstImageUrlAttribute(): ?string
    {
        return $this->images->first()?->url;
    }

    public function getNextAvailableAtAttribute(): ?string
    {
        $lastApproved = $this->bookings()
            ->where('status', 'approved')
            ->where('ends_at', '>', now())
            ->orderBy('ends_at', 'desc')
            ->first();

        if (! $lastApproved) {
            return now()->format('d.m.Y H:i');
        }

        return $lastApproved->ends_at->format('d.m.Y H:i');
    }
}
