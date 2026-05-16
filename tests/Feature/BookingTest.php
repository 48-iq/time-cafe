<?php

use App\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;

test('authenticated user can create a booking', function () {
    $user = User::factory()->create();
    $room = Room::factory()->create(['price_per_hour' => 500]);

    $this->actingAs($user)
        ->post('/bookings', [
            'room_id' => $room->id,
            'starts_at' => now()->addDay()->setHour(10)->setMinute(0)->toDateTimeString(),
            'ends_at' => now()->addDay()->setHour(12)->setMinute(0)->toDateTimeString(),
            'people_count' => 2,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'room_id' => $room->id,
        'status' => BookingStatus::Pending->value,
        'total_price' => 1000,
    ]);
});

test('guest cannot create a booking', function () {
    $room = Room::factory()->create();

    $this->post('/bookings', [
        'room_id' => $room->id,
        'starts_at' => now()->addDay()->toDateTimeString(),
        'ends_at' => now()->addDay()->addHours(2)->toDateTimeString(),
        'people_count' => 2,
    ])->assertRedirect('/login');
});

test('user can view their own booking', function () {
    $user = User::factory()->create();
    $room = Room::factory()->create();
    $booking = Booking::factory()->create(['user_id' => $user->id, 'room_id' => $room->id]);

    $this->actingAs($user)
        ->get("/bookings/{$booking->id}")
        ->assertStatus(200);
});

test('user cannot view another users booking', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $room = Room::factory()->create();
    $booking = Booking::factory()->create(['user_id' => $other->id, 'room_id' => $room->id]);

    $this->actingAs($user)
        ->get("/bookings/{$booking->id}")
        ->assertForbidden();
});

test('admin can approve a booking', function () {
    $admin = User::factory()->admin()->create();
    $room = Room::factory()->create();
    $booking = Booking::factory()->create(['room_id' => $room->id, 'status' => BookingStatus::Pending]);

    $this->actingAs($admin)
        ->post("/bookings/{$booking->id}/approve")
        ->assertRedirect();

    expect($booking->fresh()->status)->toBe(BookingStatus::Approved);
});

test('user can cancel their own booking', function () {
    $user = User::factory()->create();
    $room = Room::factory()->create();
    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'room_id' => $room->id,
        'status' => BookingStatus::Pending,
    ]);

    $this->actingAs($user)
        ->post("/bookings/{$booking->id}/cancel")
        ->assertRedirect();

    expect($booking->fresh()->status)->toBe(BookingStatus::Cancelled);
});
