<?php

use App\Models\Room;
use App\Models\User;
use App\UserRole;

test('anyone can view rooms list', function () {
    Room::factory()->count(3)->create();

    $this->get('/rooms')->assertStatus(200);
});

test('anyone can view a room', function () {
    $room = Room::factory()->create();

    $this->get("/rooms/{$room->id}")->assertStatus(200);
});

test('admin can create a room', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post('/rooms', [
            'name' => 'Тестовая комната',
            'description' => 'Описание комнаты',
            'price_per_hour' => 800,
            'capacity' => 10,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('rooms', ['name' => 'Тестовая комната']);
});

test('regular user cannot create a room', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/rooms', [
            'name' => 'Тестовая комната',
            'description' => 'Описание',
            'price_per_hour' => 800,
            'capacity' => 10,
        ])
        ->assertForbidden();
});

test('guest cannot create a room', function () {
    $this->post('/rooms', [
        'name' => 'Тестовая комната',
        'description' => 'Описание',
        'price_per_hour' => 800,
        'capacity' => 10,
    ])->assertRedirect('/login');
});

test('admin can delete a room', function () {
    $admin = User::factory()->admin()->create();
    $room = Room::factory()->create();

    $this->actingAs($admin)
        ->delete("/rooms/{$room->id}")
        ->assertRedirect('/rooms');

    $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
});
