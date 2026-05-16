<?php

namespace App\Http\Controllers;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\Option;
use App\Models\Room;
use App\Http\Requests\StoreBookingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    use AuthorizesRequests;
    public function create(Request $request): Response
    {
        $room = Room::with(['requiredOptions', 'additionalOptions', 'bookings' => fn ($q) => $q->where('status', 'approved')->where('ends_at', '>', now())->orderBy('starts_at')])->findOrFail($request->query('room_id'));

        $bookedSlots = $room->bookings->map(fn ($b) => [
            'starts_at' => $b->starts_at->format('Y-m-d\TH:i'),
            'ends_at' => $b->ends_at->format('Y-m-d\TH:i'),
        ]);

        return Inertia::render('bookings/Create', [
            'room' => [
                'id' => $room->id,
                'name' => $room->name,
                'price_per_hour' => $room->price_per_hour,
                'capacity' => $room->capacity,
                'required_options' => $room->requiredOptions->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'price' => $o->price, 'image_url' => $o->image_url]),
                'additional_options' => $room->additionalOptions->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'price' => $o->price, 'image_url' => $o->image_url]),
                'booked_slots' => $bookedSlots,
            ],
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $room = Room::findOrFail($request->room_id);

        $hours = (int) now()->parse($request->starts_at)->diffInHours($request->ends_at);
        $optionIds = $request->input('option_ids', []);
        $optionsTotal = Option::whereIn('id', $optionIds)->sum('price');
        $totalPrice = ($room->price_per_hour * $hours) + $optionsTotal;

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'room_id' => $room->id,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'people_count' => $request->people_count,
            'status' => BookingStatus::Pending,
            'total_price' => $totalPrice,
            'notes' => $request->notes,
        ]);

        if ($optionIds) {
            $booking->options()->attach($optionIds);
        }

        return redirect()->route('bookings.show', $booking);
    }

    public function show(Booking $booking): Response
    {
        $this->authorize('view', $booking);

        $booking->load(['room.images', 'options', 'user']);

        return Inertia::render('bookings/Show', [
            'booking' => [
                'id' => $booking->id,
                'status' => $booking->status->value,
                'status_label' => $booking->status->label(),
                'status_color' => $booking->status->color(),
                'starts_at' => $booking->starts_at->format('d.m.Y H:i'),
                'ends_at' => $booking->ends_at->format('d.m.Y H:i'),
                'people_count' => $booking->people_count,
                'total_price' => $booking->total_price,
                'notes' => $booking->notes,
                'duration_hours' => $booking->duration_hours,
                'room' => [
                    'id' => $booking->room->id,
                    'name' => $booking->room->name,
                    'first_image_url' => $booking->room->first_image_url,
                ],
                'options' => $booking->options->map(fn ($o) => ['name' => $o->name, 'price' => $o->price]),
                'user' => [
                    'full_name' => $booking->user->full_name,
                    'email' => $booking->user->email,
                ],
            ],
        ]);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $booking->update(['status' => BookingStatus::Cancelled]);

        return redirect()->route('profile.show');
    }

    public function approve(Booking $booking): RedirectResponse
    {
        $this->authorize('manage', $booking);

        $booking->update(['status' => BookingStatus::Approved]);

        return back();
    }

    public function reject(Booking $booking): RedirectResponse
    {
        $this->authorize('manage', $booking);

        $booking->update(['status' => BookingStatus::Rejected]);

        return back();
    }
}
