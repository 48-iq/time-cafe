<?php

use App\Models\User;
use App\UserRole;

test('registration page is accessible', function () {
    $this->get('/register')->assertStatus(200);
});

test('user can register with required fields', function () {
    $this->post('/register', [
        'first_name' => 'Иван',
        'last_name' => 'Иванов',
        'email' => 'ivan@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect();

    $this->assertDatabaseHas('users', [
        'first_name' => 'Иван',
        'last_name' => 'Иванов',
        'email' => 'ivan@example.com',
    ]);

    $user = User::where('email', 'ivan@example.com')->first();
    expect($user->role)->toBe(UserRole::User);
    expect($user->is_blocked)->toBeFalse();
});

test('registration fails without required fields', function () {
    $this->post('/register', [])
        ->assertSessionHasErrors(['first_name', 'last_name', 'email', 'password']);
});

test('registration fails with duplicate email', function () {
    User::factory()->create(['email' => 'dup@example.com']);

    $this->post('/register', [
        'first_name' => 'Тест',
        'last_name' => 'Тестов',
        'email' => 'dup@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors(['email']);
});

test('new user role is user by default', function () {
    $this->post('/register', [
        'first_name' => 'Новый',
        'last_name' => 'Пользователь',
        'email' => 'new@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $user = User::where('email', 'new@example.com')->first();
    expect($user->role)->toBe(UserRole::User);
});
