<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'category_id',
        'priority',
        'status',
        'user_id',
        'assigned_to',
        'opened_at',
        'assigned_at',
        'in_progress_at',
        'solved_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'priority' => TicketPriority::class,
            'status' => TicketStatus::class,
            'opened_at' => 'datetime',
            'assigned_at' => 'datetime',
            'in_progress_at' => 'datetime',
            'solved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    // Boot method untuk auto-generate ticket number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = self::generateTicketNumber();
            }
            if (empty($ticket->opened_at)) {
                $ticket->opened_at = now();
            }
        });
    }

    // Generate unique ticket number
    public static function generateTicketNumber(): string
    {
        $prefix = 'TKT';
        $date = now()->format('Ymd');
        
        do {
            $random = strtoupper(Str::random(4));
            $ticketNumber = "{$prefix}-{$date}-{$random}";
        } while (self::where('ticket_number', $ticketNumber)->exists());

        return $ticketNumber;
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function logs()
    {
        return $this->hasMany(TicketLog::class)->orderBy('created_at', 'desc');
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class)->orderBy('created_at', 'asc');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', TicketStatus::OPEN);
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', TicketStatus::ASSIGNED);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', TicketStatus::IN_PROGRESS);
    }

    public function scopeSolved($query)
    {
        return $query->where('status', TicketStatus::SOLVED);
    }

    public function scopeClosed($query)
    {
        return $query->where('status', TicketStatus::CLOSED);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Helper methods
    public function isOpen(): bool
    {
        return $this->status === TicketStatus::OPEN;
    }

    public function isAssigned(): bool
    {
        return $this->status === TicketStatus::ASSIGNED;
    }

    public function isInProgress(): bool
    {
        return $this->status === TicketStatus::IN_PROGRESS;
    }

    public function isSolved(): bool
    {
        return $this->status === TicketStatus::SOLVED;
    }

    public function isClosed(): bool
    {
        return $this->status === TicketStatus::CLOSED;
    }

    public function canBeAssigned(): bool
    {
        return in_array($this->status, [TicketStatus::OPEN, TicketStatus::REOPENED]);
    }

    public function canBeWorked(): bool
    {
        return in_array($this->status, [TicketStatus::ASSIGNED, TicketStatus::IN_PROGRESS]);
    }

    public function canBeSolved(): bool
    {
        return $this->status === TicketStatus::IN_PROGRESS;
    }

    public function canBeClosed(): bool
    {
        return $this->status === TicketStatus::SOLVED;
    }
}