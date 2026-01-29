<?php

namespace App\Livewire\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Daftar Tiket')]
class TicketList extends Component
{
    use WithPagination;

    #[Url(as: 'status')]
    public $filterStatus = '';

    #[Url(as: 'priority')]
    public $filterPriority = '';

    #[Url(as: 'search')]
    public $search = '';

    public $perPage = 10;

    // 🔥 COMPLETE EVENT LISTENERS - Auto-refresh untuk semua aksi ticket!
    #[On('refreshTicketList')]
    #[On('ticketUpdated')]
    #[On('ticketStatusChanged')]
    #[On('ticketAssigned')]
    #[On('ticketCreated')]
    #[On('ticket-status-updated')]     // ✅ Event dari TicketStatusUpdate
    #[On('ticket-assigned')]            // ✅ Event dari TicketAssign
    #[On('ticket-closed')]              // ✅ Event dari close action
    #[On('ticket-reopened')]            // ✅ Event dari reopen action
    #[On('comment-added')]              // ✅ Event dari comment (optional, tapi bagus buat update timestamp)
    public function refresh()
    {
        // This method will be called when any of the events are dispatched
        // Livewire will automatically re-render the component
        $this->resetPage(); // Reset ke page 1 supaya update keliatan
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterPriority()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Ticket::with(['user', 'assignedUser', 'category']);

        // Filter berdasarkan role
        $user = auth()->user();
        if ($user->isUser()) {
            // User hanya lihat tiketnya sendiri
            $query->where('user_id', $user->id);
        } elseif ($user->isItSupport()) {
            // IT Support lihat tiket yang di-assign ke dia atau yang belum di-assign
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhereNull('assigned_to');
            });
        }
        // Admin lihat semua (tidak perlu filter)

        // Filter status
        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        // Filter priority
        if ($this->filterPriority) {
            $query->where('priority', $this->filterPriority);
        }

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('ticket_number', 'like', '%' . $this->search . '%')
                  ->orWhere('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        $tickets = $query->latest()->paginate($this->perPage);

        return view('livewire.tickets.ticket-list', [
            'tickets' => $tickets,
            'statuses' => TicketStatus::cases(),
        ]);
    }
}