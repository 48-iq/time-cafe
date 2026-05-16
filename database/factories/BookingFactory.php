<?php

namespace Database\Factories;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('+1 day', '+30 days');
        $endsAt = (clone $startsAt)->modify('+2 hours');

        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'people_count' => fake()->numberBetween(1, 10),
            'status' => BookingStatus::Pending,
            'total_price' => fake()->numberBetween(500, 5000),
            'notes' => null,
        ];
    }
}
