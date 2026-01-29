<?php

namespace App\Livewire\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class TicketAssign extends Component
{
    use AuthorizesRequests;

    public Ticket $ticket;
    public $selectedUser = '';
    public $showModal = false;

    public function mount(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function assignTicket()
    {
        $this->authorize('assign', $this->ticket);

        $this->validate([
            'selectedUser' => 'required|exists:users,id',
        ], [
            'selectedUser.required' => 'Pilih IT Support yang akan ditugaskan',
            'selectedUser.exists' => 'IT Support tidak valid',
        ]);

        $assignedUser = User::find($this->selectedUser);

        // Update ticket
        $this->ticket->update([
            'assigned_to' => $this->selectedUser,
            'status' => TicketStatus::ASSIGNED,
            'assigned_at' => now(), // Tambah timestamp
        ]);

        // Log activity
        TicketLog::create([
            'ticket_id' => $this->ticket->id,
            'user_id' => auth()->id(),
            'action' => 'assigned',
            'notes' => 'Tiket ditugaskan kepada ' . $assignedUser->name,
        ]);

        $this->showModal = false;
        $this->selectedUser = '';
        
        session()->flash('success', 'Tiket berhasil ditugaskan kepada ' . $assignedUser->name);
        
        // PENTING: Dispatch multiple events untuk trigger refresh di semua component
        $this->dispatch('ticketUpdated'); // Event untuk ticket detail
        $this->dispatch('ticketAssigned', ticketId: $this->ticket->id); // Event spesifik assign
        $this->dispatch('refreshDashboard')->to('dashboard.admin-dashboard'); // Refresh admin dashboard
        $this->dispatch('refreshDashboard')->to('dashboard.it-support-dashboard'); // Refresh IT dashboard
        $this->dispatch('refreshTicketList')->to('tickets.ticket-list'); // Refresh ticket list
        
        $this->ticket->refresh();
    }

    public function render()
    {
        // Get all IT Support users
        $itSupportUsers = User::where('role', 'it_support')->get();

        return view('livewire.tickets.ticket-assign', [
            'itSupportUsers' => $itSupportUsers,
        ]);
    }
}