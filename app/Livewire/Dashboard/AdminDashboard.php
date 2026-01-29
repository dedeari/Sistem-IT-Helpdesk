<?php

namespace App\Livewire\Dashboard;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use App\Services\DurationCalculator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Administrator')]
class AdminDashboard extends Component
{
    // Listen to events for auto-refresh
    #[On('refreshDashboard')]
    #[On('ticketUpdated')]
    #[On('ticketStatusChanged')]
    #[On('ticketAssigned')]
    #[On('ticketCreated')]
    public function refresh()
    {
        // This method will be called when any of the events are dispatched
        // Livewire will automatically re-render the component
    }

    public function render()
    {
        // Overall statistics
        $stats = [
            'total_tickets' => Ticket::count(),
            'open_tickets' => Ticket::whereIn('status', [TicketStatus::OPEN, TicketStatus::ASSIGNED])->count(),
            'in_progress' => Ticket::where('status', TicketStatus::IN_PROGRESS)->count(),
            'solved_today' => Ticket::where('status', TicketStatus::SOLVED)->whereDate('solved_at', today())->count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_it_support' => User::where('role', 'it_support')->count(),
        ];

        // Recent tickets
        $recentTickets = Ticket::with(['user', 'assignedUser', 'category'])
            ->latest()
            ->take(10)
            ->get();

        // IT Support performance
        $itSupportPerformance = User::where('role', 'it_support')
            ->withCount([
                'assignedTickets',
                'assignedTickets as solved_tickets' => function ($query) {
                    $query->whereIn('status', [TicketStatus::SOLVED, TicketStatus::CLOSED]);
                },
                'assignedTickets as active_tickets' => function ($query) {
                    $query->whereIn('status', [TicketStatus::ASSIGNED, TicketStatus::IN_PROGRESS]);
                }
            ])
            ->get();

        // Tickets by status
        $ticketsByStatus = [
            'open' => Ticket::where('status', TicketStatus::OPEN)->count(),
            'assigned' => Ticket::where('status', TicketStatus::ASSIGNED)->count(),
            'in_progress' => Ticket::where('status', TicketStatus::IN_PROGRESS)->count(),
            'solved' => Ticket::where('status', TicketStatus::SOLVED)->count(),
            'closed' => Ticket::where('status', TicketStatus::CLOSED)->count(),
        ];

        return view('livewire.dashboard.admin-dashboard', [
            'stats' => $stats,
            'recentTickets' => $recentTickets,
            'itSupportPerformance' => $itSupportPerformance,
            'ticketsByStatus' => $ticketsByStatus,
        ]);
    }
}