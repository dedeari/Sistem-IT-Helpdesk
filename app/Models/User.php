<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    // Relationships
    public function createdTickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function ticketLogs()
    {
        return $this->hasMany(TicketLog::class);
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    // Role checks
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isItSupport(): bool
    {
        return $this->role === UserRole::IT_SUPPORT;
    }

    public function isUser(): bool
    {
        return $this->role === UserRole::USER;
    }

    public function canManageUsers(): bool
    {
        return $this->role->canManageUsers();
    }

    public function canAssignTickets(): bool
    {
        return $this->role->canAssignTickets();
    }

    public function canResolveTickets(): bool
    {
        return $this->role->canResolveTickets();
    }
}