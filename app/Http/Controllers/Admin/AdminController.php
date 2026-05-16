<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Option;
use App\Models\Room;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function index(): Response
    {
        $users = User::orderBy('created_at', 'desc')
            ->get(['id', 'first_name', 'last_name', 'email', 'role', 'is_blocked']);

        $options = Option::orderBy('name')->get();

        $rooms = Room::withCount('bookings')
            ->with('images')
            ->orderBy('name')
            ->get()
            ->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'price_per_hour' => $room->price_per_hour,
                'first_image_url' => $room->first_image_url,
                'bookings_count' => $room->bookings_count,
            ]);

        $bookings = Booking::with(['user', 'room'])
            ->orderBy('starts_at', 'desc')
            ->get()
            ->map(fn (Booking $booking) => [
                'id' => $booking->id,
                'status' => $booking->status->value,
                'status_label' => $booking->status->label(),
                'status_color' => $booking->status->color(),
                'starts_at' => $booking->starts_at->format('d.m.Y H:i'),
                'ends_at' => $booking->ends_at->format('d.m.Y H:i'),
                'people_count' => $booking->people_count,
                'total_price' => $booking->total_price,
                'user_name' => $booking->user->full_name,
                'user_email' => $booking->user->email,
                'room_name' => $booking->room->name,
            ]);

        $currentUser = request()->user();

        return Inertia::render('admin/Index', [
            'currentUser' => [
                'id' => $currentUser->id,
                'role' => $currentUser->role->value,
            ],
            'users' => $users->map(fn (User $u) => [
                'id' => $u->id,
                'full_name' => $u->full_name,
                'email' => $u->email,
                'role' => $u->role->value,
                'is_blocked' => $u->is_blocked,
            ]),
            'options' => $options->map(fn (Option $o) => [
                'id' => $o->id,
                'name' => $o->name,
                'description' => $o->description,
                'price' => $o->price,
                'image_url' => $o->image_url,
            ]),
            'rooms' => $rooms,
            'bookings' => $bookings,
        ]);
    }
}
