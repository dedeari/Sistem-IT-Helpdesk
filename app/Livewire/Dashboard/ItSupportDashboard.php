<?php

namespace App\Livewire\Dashboard;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Services\DurationCalculator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard IT Support')]
class ItSupportDashboard extends Component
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
        $user = auth()->user();

        // Statistik tiket yang di-assign ke IT Support ini
        $myTickets = Ticket::where('assigned_to', $user->id);
        
        $stats = [
            'assigned' => (clone $myTickets)->where('status', TicketStatus::ASSIGNED)->count(),
            'in_progress' => (clone $myTickets)->where('status', TicketStatus::IN_PROGRESS)->count(),
            'solved_today' => (clone $myTickets)->where('status', TicketStatus::SOLVED)
                ->whereDate('solved_at', today())->count(),
            'total_assigned' => $myTickets->count(),
        ];

        // Tiket yang perlu perhatian (assigned & in_progress)
        $activeTickets = Ticket::with(['user', 'category'])
            ->where('assigned_to', $user->id)
            ->whereIn('status', [TicketStatus::ASSIGNED, TicketStatus::IN_PROGRESS])
            ->latest()
            ->take(10)
            ->get();

        // Tiket baru yang belum di-assign (untuk inisiatif IT Support)
        $unassignedTickets = Ticket::with(['user', 'category'])
            ->whereNull('assigned_to')
            ->where('status', TicketStatus::OPEN)
            ->latest()
            ->take(5)
            ->get();

        // Rata-rata resolution time bulan ini
        $calculator = new DurationCalculator();
        $resolvedThisMonth = Ticket::where('assigned_to', $user->id)
            ->whereNotNull('solved_at')
            ->whereMonth('solved_at', now()->month)
            ->get();

        $avgResolutionMinutes = $calculator->getAverageResolutionTime($resolvedThisMonth);

        return view('livewire.dashboard.it-support-dashboard', [
            'stats' => $stats,
            'activeTickets' => $activeTickets,
            'unassignedTickets' => $unassignedTickets,
            'avgResolutionTime' => $avgResolutionMinutes ? round($avgResolutionMinutes / 60, 1) . ' jam' : 'N/A',
        ]);
    }
}