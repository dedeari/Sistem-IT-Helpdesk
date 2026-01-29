<?php

namespace App\Livewire\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Services\DurationCalculator;
use App\Services\TicketService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Title;
use Livewire\Component;

class TicketDetail extends Component
{
    use AuthorizesRequests;

    public Ticket $ticket;
    public $comment = '';
    public $reopenReason = '';
    public $showReopenModal = false;

    // 🔥 EVENT LISTENERS - Auto refresh pas ada perubahan!
    protected $listeners = [
        'ticket-assigned' => 'refreshTicket',
        'ticket-status-updated' => 'refreshTicket',
        'ticket-closed' => 'refreshTicket',
        'ticket-reopened' => 'refreshTicket',
        'comment-added' => 'refreshTicket',
        'ticketUpdated' => '$refresh', // Legacy listener (keep for compatibility)
    ];

    public function mount(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        $this->ticket = $ticket;
    }

    /**
     * 🔥 Method untuk refresh data ticket
     */
    public function refreshTicket()
    {
        $this->ticket->refresh();
        $this->ticket->load(['user', 'assignedUser', 'category', 'comments.user', 'logs.user']);
    }

    public function addComment()
    {
        $this->validate([
            'comment' => 'required|min:5',
        ]);

        TicketComment::create([
            'ticket_id' => $this->ticket->id,
            'user_id' => auth()->id(),
            'comment' => $this->comment,
        ]);

        $this->comment = '';
        $this->ticket->refresh();
        
        // Dispatch event biar komponen lain juga refresh
        $this->dispatch('comment-added');
        
        session()->flash('success', 'Komentar berhasil ditambahkan');
    }

    public function closeTicket()
    {
        $this->authorize('close', $this->ticket);

        $service = new TicketService();
        $service->closeTicket($this->ticket, auth()->id());

        $this->ticket->refresh();
        
        // Dispatch event biar komponen lain juga refresh
        $this->dispatch('ticket-closed');
        
        session()->flash('success', 'Tiket berhasil ditutup');
    }

    public function reopenTicket()
    {
        $this->authorize('reopen', $this->ticket);

        $this->validate([
            'reopenReason' => 'required|min:10',
        ], [
            'reopenReason.required' => 'Alasan pembukaan kembali harus diisi',
            'reopenReason.min' => 'Alasan minimal 10 karakter',
        ]);

        $service = new TicketService();
        $service->reopenTicket($this->ticket, auth()->id(), $this->reopenReason);

        $this->ticket->refresh();
        $this->showReopenModal = false;
        $this->reopenReason = '';
        
        // Dispatch event biar komponen lain juga refresh
        $this->dispatch('ticket-reopened');
        
        session()->flash('success', 'Tiket berhasil dibuka kembali');
    }

    public function render()
    {
        $calculator = new DurationCalculator();

        return view('livewire.tickets.ticket-detail', [
            'durations' => [
                'response_time' => $calculator->getResponseTime($this->ticket),
                'resolution_time' => $calculator->getResolutionTime($this->ticket),
                'total_time' => $calculator->getTotalTime($this->ticket),
            ],
        ])->title('Detail Tiket #' . $this->ticket->ticket_number);
    }
}