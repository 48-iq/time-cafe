<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id || $user->isAdmin();
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id && in_array($booking->status->value, ['pending', 'approved']);
    }

    public function manage(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }
}
