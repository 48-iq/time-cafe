<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@timecafe.ru'],
            [
                'first_name' => 'Супер',
                'last_name' => 'Администратор',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => UserRole::SuperAdmin,
                'is_blocked' => false,
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@timecafe.ru'],
            [
                'first_name' => 'Тестовый',
                'last_name' => 'Пользователь',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => UserRole::User,
                'is_blocked' => false,
            ]
        );
    }
}
