<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Support\Facades\DB;

class TicketService
{
    /**
     * Assign tiket ke IT Support
     */
    public function assignTicket(Ticket $ticket, int $assignedToUserId, int $assignedByUserId): bool
    {
        return DB::transaction(function () use ($ticket, $assignedToUserId, $assignedByUserId) {
            $oldAssignedTo = $ticket->assigned_to;

            $ticket->update([
                'assigned_to' => $assignedToUserId,
                'status' => TicketStatus::ASSIGNED,
                'assigned_at' => now(),
            ]);

            // Log activity
            TicketLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => $assignedByUserId,
                'action' => 'assigned',
                'old_value' => $oldAssignedTo,
                'new_value' => $assignedToUserId,
                'notes' => 'Tiket ditugaskan ke IT Support',
            ]);

            return true;
        });
    }

    /**
     * Update status tiket
     */
    public function updateStatus(Ticket $ticket, TicketStatus $newStatus, int $userId, ?string $notes = null): bool
    {
        return DB::transaction(function () use ($ticket, $newStatus, $userId, $notes) {
            $oldStatus = $ticket->status;

            $updateData = ['status' => $newStatus];

            // Set timestamp sesuai status
            match($newStatus) {
                TicketStatus::IN_PROGRESS => $updateData['in_progress_at'] = now(),
                TicketStatus::SOLVED => $updateData['solved_at'] = now(),
                TicketStatus::CLOSED => $updateData['closed_at'] = now(),
                default => null,
            };

            $ticket->update($updateData);

            // Log activity
            TicketLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => $userId,
                'action' => 'status_changed',
                'old_value' => $oldStatus->value,
                'new_value' => $newStatus->value,
                'notes' => $notes ?? "Status diubah dari {$oldStatus->label()} ke {$newStatus->label()}",
            ]);

            return true;
        });
    }

    /**
     * User konfirmasi tiket selesai (close)
     */
    public function closeTicket(Ticket $ticket, int $userId): bool
    {
        if (!$ticket->canBeClosed()) {
            return false;
        }

        return $this->updateStatus($ticket, TicketStatus::CLOSED, $userId, 'Tiket ditutup oleh user');
    }

    /**
     * User menolak solusi (reopen)
     */
    public function reopenTicket(Ticket $ticket, int $userId, string $reason): bool
    {
        return DB::transaction(function () use ($ticket, $userId, $reason) {
            $ticket->update([
                'status' => TicketStatus::REOPENED,
                'solved_at' => null,
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => $userId,
                'action' => 'reopened',
                'old_value' => TicketStatus::SOLVED->value,
                'new_value' => TicketStatus::REOPENED->value,
                'notes' => "Tiket dibuka kembali. Alasan: {$reason}",
            ]);

            return true;
        });
    }

    /**
     * Update prioritas tiket
     */
    public function updatePriority(Ticket $ticket, string $newPriority, int $userId): bool
    {
        return DB::transaction(function () use ($ticket, $newPriority, $userId) {
            $oldPriority = $ticket->priority;

            $ticket->update(['priority' => $newPriority]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => $userId,
                'action' => 'priority_changed',
                'old_value' => $oldPriority->value,
                'new_value' => $newPriority,
                'notes' => 'Prioritas tiket diubah',
            ]);

            return true;
        });
    }
}