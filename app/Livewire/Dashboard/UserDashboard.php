<?php

namespace App\Livewire\Dashboard;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Karyawan')]
class UserDashboard extends Component
{
    // Listen to events for auto-refresh
    #[On('refreshDashboard')]
    #[On('ticketUpdated')]
    #[On('ticketStatusChanged')]
    #[On('ticketAssigned')]
    public function refresh()
    {
        // This method will be called when any of the events are dispatched
        // Livewire will automatically re-render the component
    }

    public function render()
    {
        $user = auth()->user();

        // Statistik tiket user
        $myTickets = Ticket::where('user_id', $user->id);
        
        $stats = [
            'total' => (clone $myTickets)->count(),
            'open' => (clone $myTickets)->whereIn('status', [TicketStatus::OPEN, TicketStatus::ASSIGNED])->count(),
            'in_progress' => (clone $myTickets)->where('status', TicketStatus::IN_PROGRESS)->count(),
            'solved' => (clone $myTickets)->where('status', TicketStatus::SOLVED)->count(),
            'closed' => (clone $myTickets)->where('status', TicketStatus::CLOSED)->count(),
        ];

        // Tiket terbaru user
        $recentTickets = Ticket::with(['assignedUser', 'category'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Tiket yang perlu konfirmasi (status solved)
        $pendingConfirmation = Ticket::with(['assignedUser', 'category'])
            ->where('user_id', $user->id)
            ->where('status', TicketStatus::SOLVED)
            ->latest()
            ->get();

        return view('livewire.dashboard.user-dashboard', [
            'stats' => $stats,
            'recentTickets' => $recentTickets,
            'pendingConfirmation' => $pendingConfirmation,
        ]);
    }
}