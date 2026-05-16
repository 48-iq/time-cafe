<?php

namespace App;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Pending => 'На рассмотрении',
            self::Approved => 'Подтверждено',
            self::Rejected => 'Отклонено',
            self::Cancelled => 'Отменено',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending => 'yellow',
            self::Approved => 'green',
            self::Rejected => 'red',
            self::Cancelled => 'red',
        };
    }
}
