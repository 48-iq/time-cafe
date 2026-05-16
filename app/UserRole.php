<?php

namespace App;

enum UserRole: string
{
    case User = 'user';
    case Admin = 'admin';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match($this) {
            self::User => 'Пользователь',
            self::Admin => 'Администратор',
            self::SuperAdmin => 'Супер-администратор',
        };
    }

    public function isAdmin(): bool
    {
        return in_array($this, [self::Admin, self::SuperAdmin]);
    }

    public function isSuperAdmin(): bool
    {
        return $this === self::SuperAdmin;
    }
}
