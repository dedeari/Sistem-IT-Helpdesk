<?php

namespace App\Enums;

enum TicketStatus: string
{
    case OPEN = 'open';
    case ASSIGNED = 'assigned';
    case IN_PROGRESS = 'in_progress';
    case SOLVED = 'solved';
    case CLOSED = 'closed';
    case REOPENED = 'reopened';

    public function label(): string
    {
        return match($this) {
            self::OPEN => 'Baru',
            self::ASSIGNED => 'Ditugaskan',
            self::IN_PROGRESS => 'Sedang Dikerjakan',
            self::SOLVED => 'Selesai',
            self::CLOSED => 'Ditutup',
            self::REOPENED => 'Dibuka Kembali',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::OPEN => 'blue',
            self::ASSIGNED => 'yellow',
            self::IN_PROGRESS => 'orange',
            self::SOLVED => 'green',
            self::CLOSED => 'gray',
            self::REOPENED => 'red',
        };
    }
}