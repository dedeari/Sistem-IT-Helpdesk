<?php

namespace App\Livewire\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class TicketStatusUpdate extends Component
{
    use AuthorizesRequests;

    public Ticket $ticket;
    public $newStatus = '';
    public $notes = '';
    public $showModal = false;

    public function mount(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function updateStatus()
    {
        $this->authorize('updateStatus', $this->ticket);

        $this->validate([
            'newStatus' => 'required|in:open,assigned,in_progress,solved,closed,reopened',
            'notes' => 'nullable|min:5',
        ], [
            'newStatus.required' => 'Status baru harus dipilih',
            'newStatus.in' => 'Status tidak valid',
            'notes.min' => 'Catatan minimal 5 karakter',
        ]);

        $oldStatus = $this->ticket->status->label();
        $newStatusEnum = TicketStatus::from($this->newStatus);

        // Update ticket with timestamps
        $updateData = [
            'status' => $newStatusEnum,
        ];

        // Add timestamps based on status
        if ($newStatusEnum->value === 'in_progress' && !$this->ticket->in_progress_at) {
            $updateData['in_progress_at'] = now();
        }
        if ($newStatusEnum->value === 'solved' && !$this->ticket->solved_at) {
            $updateData['solved_at'] = now();
        }
        if ($newStatusEnum->value === 'closed' && !$this->ticket->closed_at) {
            $updateData['closed_at'] = now();
        }

        $this->ticket->update($updateData);

        // Log activity
        TicketLog::create([
            'ticket_id' => $this->ticket->id,
            'user_id' => auth()->id(),
            'action' => 'status_changed',
            'old_value' => $oldStatus,
            'new_value' => $newStatusEnum->label(),
            'notes' => $this->notes ?: 'Status diubah dari ' . $oldStatus . ' ke ' . $newStatusEnum->label(),
        ]);

        $this->showModal = false;
        $this->newStatus = '';
        $this->notes = '';
        
        session()->flash('success', 'Status tiket berhasil diubah');
        
        // 🔥 DISPATCH EVENTS - Trigger refresh di semua component!
        $this->dispatch('ticket-status-updated'); // ✅ Event utama untuk TicketDetail & TicketList
        $this->dispatch('ticketUpdated'); // Legacy event (backward compatibility)
        $this->dispatch('ticketStatusChanged', ticketId: $this->ticket->id, newStatus: $newStatusEnum->value); // Event spesifik status
        
        // Dispatch ke dashboard components
        $this->dispatch('refreshDashboard')->to('dashboard.admin-dashboard');
        $this->dispatch('refreshDashboard')->to('dashboard.it-support-dashboard');
        $this->dispatch('refreshDashboard')->to('dashboard.user-dashboard');
        
        // Dispatch ke ticket list
        $this->dispatch('refreshTicketList')->to('tickets.ticket-list');
        
        $this->ticket->refresh();
    }

    public function render()
    {
        // Get available status transitions based on current status
        $availableStatuses = $this->getAvailableStatuses();

        return view('livewire.tickets.ticket-status-update', [
            'availableStatuses' => $availableStatuses,
        ]);
    }

    private function getAvailableStatuses()
    {
        $current = $this->ticket->status->value;

        // Status transitions - PENTING: Pakai 'solved' bukan 'resolved'!
        $transitions = [
            'open' => ['assigned', 'in_progress'],
            'assigned' => ['in_progress', 'open'],
            'in_progress' => ['solved', 'assigned'],
            'solved' => ['closed', 'in_progress'],
            'closed' => [],
            'reopened' => ['assigned', 'in_progress'],
        ];

        $available = $transitions[$current] ?? [];
        
        return collect($available)->map(function ($status) {
            return [
                'value' => $status,
                'label' => TicketStatus::from($status)->label(),
            ];
        });
    }
}