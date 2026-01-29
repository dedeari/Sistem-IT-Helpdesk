<?php

namespace App\Services;

use App\Models\Ticket;
use Carbon\Carbon;

class DurationCalculator
{
    /**
     * Hitung durasi response time (dari dibuat sampai di-assign)
     */
    public function getResponseTime(Ticket $ticket): ?array
    {
        if (!$ticket->opened_at || !$ticket->assigned_at) {
            return null;
        }

        $start = Carbon::parse($ticket->opened_at);
        $end = Carbon::parse($ticket->assigned_at);

        return $this->calculateDuration($start, $end);
    }

    /**
     * Hitung durasi resolution time (dari di-assign sampai solved)
     */
    public function getResolutionTime(Ticket $ticket): ?array
    {
        if (!$ticket->assigned_at || !$ticket->solved_at) {
            return null;
        }

        $start = Carbon::parse($ticket->assigned_at);
        $end = Carbon::parse($ticket->solved_at);

        return $this->calculateDuration($start, $end);
    }

    /**
     * Hitung total durasi (dari dibuat sampai closed)
     */
    public function getTotalTime(Ticket $ticket): ?array
    {
        if (!$ticket->opened_at || !$ticket->closed_at) {
            return null;
        }

        $start = Carbon::parse($ticket->opened_at);
        $end = Carbon::parse($ticket->closed_at);

        return $this->calculateDuration($start, $end);
    }

    /**
     * Hitung durasi antara dua waktu
     */
    private function calculateDuration(Carbon $start, Carbon $end): array
    {
        $diff = $start->diff($end);

        $totalMinutes = $start->diffInMinutes($end);
        $totalHours = $start->diffInHours($end);
        $totalDays = $start->diffInDays($end);

        return [
            'days' => $diff->d,
            'hours' => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
            'total_minutes' => $totalMinutes,
            'total_hours' => $totalHours,
            'total_days' => $totalDays,
            'formatted' => $this->formatDuration($diff),
            'human_readable' => $start->diffForHumans($end, [
                'parts' => 2,
                'short' => false,
            ]),
        ];
    }

    /**
     * Format durasi ke string yang mudah dibaca
     */
    private function formatDuration(\DateInterval $diff): string
    {
        $parts = [];

        if ($diff->d > 0) {
            $parts[] = $diff->d . ' hari';
        }
        if ($diff->h > 0) {
            $parts[] = $diff->h . ' jam';
        }
        if ($diff->i > 0) {
            $parts[] = $diff->i . ' menit';
        }

        if (empty($parts) && $diff->s > 0) {
            $parts[] = $diff->s . ' detik';
        }

        return empty($parts) ? '0 detik' : implode(' ', $parts);
    }

    /**
     * Hitung rata-rata response time untuk beberapa tiket
     */
    public function getAverageResponseTime($tickets): ?float
    {
        $validTickets = $tickets->filter(function ($ticket) {
            return $ticket->opened_at && $ticket->assigned_at;
        });

        if ($validTickets->isEmpty()) {
            return null;
        }

        $totalMinutes = $validTickets->sum(function ($ticket) {
            return Carbon::parse($ticket->opened_at)->diffInMinutes($ticket->assigned_at);
        });

        return $totalMinutes / $validTickets->count();
    }

    /**
     * Hitung rata-rata resolution time untuk beberapa tiket
     */
    public function getAverageResolutionTime($tickets): ?float
    {
        $validTickets = $tickets->filter(function ($ticket) {
            return $ticket->assigned_at && $ticket->solved_at;
        });

        if ($validTickets->isEmpty()) {
            return null;
        }

        $totalMinutes = $validTickets->sum(function ($ticket) {
            return Carbon::parse($ticket->assigned_at)->diffInMinutes($ticket->solved_at);
        });

        return $totalMinutes / $validTickets->count();
    }
}