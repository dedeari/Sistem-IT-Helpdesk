<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * Determine if the user can view any tickets
     */
    public function viewAny(User $user): bool
    {
        return true; // Semua user bisa lihat tiket (dengan filter di query)
    }

    /**
     * Determine if the user can view the ticket
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // Admin & IT Support bisa lihat semua
        if ($user->isAdmin() || $user->isItSupport()) {
            return true;
        }

        // User hanya bisa lihat tiketnya sendiri
        return $ticket->user_id === $user->id;
    }

    /**
     * Determine if the user can create tickets
     */
    public function create(User $user): bool
    {
        return true; // Semua user bisa buat tiket
    }

    /**
     * Determine if the user can update the ticket
     */
    public function update(User $user, Ticket $ticket): bool
    {
        // Admin bisa update semua
        if ($user->isAdmin()) {
            return true;
        }

        // IT Support bisa update tiket yang ditugaskan ke mereka
        if ($user->isItSupport() && $ticket->assigned_to === $user->id) {
            return true;
        }

        // User bisa update tiket sendiri yang masih open
        return $ticket->user_id === $user->id && $ticket->status->value === 'open';
    }

    /**
     * Determine if the user can assign tickets
     * PENTING: Ini dipanggil dari view dengan @can('assign', $ticket)
     */
    public function assign(User $user, Ticket $ticket): bool
    {
        // Admin bisa assign semua tiket
        if ($user->isAdmin()) {
            return true;
        }

        // IT Support bisa assign tiket
        if ($user->isItSupport()) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can update ticket status
     * PENTING: Ini dipanggil dari view dengan @can('updateStatus', $ticket)
     */
    public function updateStatus(User $user, Ticket $ticket): bool
    {
        // Admin bisa ubah status semua tiket
        if ($user->isAdmin()) {
            return true;
        }

        // IT Support bisa ubah status tiket yang ditugaskan ke mereka
        if ($user->isItSupport() && $ticket->assigned_to === $user->id) {
            return true;
        }

        // IT Support juga bisa ubah status tiket yang belum di-assign
        if ($user->isItSupport() && $ticket->assigned_to === null) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can close the ticket
     */
    public function close(User $user, Ticket $ticket): bool
    {
        // Admin bisa close semua
        if ($user->isAdmin()) {
            return true;
        }

        // IT Support yang assigned bisa close
        if ($user->isItSupport() && $ticket->assigned_to === $user->id) {
            return true;
        }

        // User bisa close tiket sendiri yang sudah solved
        if ($ticket->user_id === $user->id && $ticket->status->value === 'solved') {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can reopen the ticket
     */
    public function reopen(User $user, Ticket $ticket): bool
    {
        // Hanya pembuat tiket yang bisa reopen tiket yang closed
        return $ticket->user_id === $user->id && $ticket->status->value === 'closed';
    }

    /**
     * Determine if the user can delete the ticket
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }

    /**
     * Legacy method untuk compatibility
     * Redirect ke updateStatus
     */
    public function changeStatus(User $user, Ticket $ticket): bool
    {
        return $this->updateStatus($user, $ticket);
    }
}