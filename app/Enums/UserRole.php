<?php

namespace App\Enums;

enum UserRole: string
{
    case USER = 'user';
    case IT_SUPPORT = 'it_support';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match($this) {
            self::USER => 'Karyawan',
            self::IT_SUPPORT => 'IT Support',
            self::ADMIN => 'Administrator',
        };
    }

    public function canManageUsers(): bool
    {
        return $this === self::ADMIN;
    }

    public function canAssignTickets(): bool
    {
        return in_array($this, [self::IT_SUPPORT, self::ADMIN]);
    }

    public function canResolveTickets(): bool
    {
        return in_array($this, [self::IT_SUPPORT, self::ADMIN]);
    }
}