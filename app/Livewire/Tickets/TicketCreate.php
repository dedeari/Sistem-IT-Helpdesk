<?php

namespace App\Livewire\Tickets;

use App\Enums\TicketPriority;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Buat Tiket Baru')]
class TicketCreate extends Component
{
    public $title = '';
    public $description = '';
    public $category_id = '';
    public $priority = 'medium';

    public function rules()
    {
        return [
            'title' => 'required|min:10|max:255',
            'description' => 'required|min:20',
            'category_id' => 'required|exists:categories,id',
            'priority' => 'required|in:low,medium,high,urgent',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Judul tiket harus diisi',
            'title.min' => 'Judul tiket minimal 10 karakter',
            'title.max' => 'Judul tiket maksimal 255 karakter',
            'description.required' => 'Deskripsi masalah harus diisi',
            'description.min' => 'Deskripsi minimal 20 karakter',
            'category_id.required' => 'Kategori harus dipilih',
            'category_id.exists' => 'Kategori tidak valid',
            'priority.required' => 'Prioritas harus dipilih',
            'priority.in' => 'Prioritas tidak valid',
        ];
    }

    public function createTicket()
    {
        try {
            // Validate
            $validated = $this->validate();

            // Log untuk debugging
            Log::info('Creating ticket', $validated);

            // Create ticket in transaction
            $ticket = DB::transaction(function () use ($validated) {
                $ticket = Ticket::create([
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'category_id' => $validated['category_id'],
                    'priority' => $validated['priority'],
                    'user_id' => auth()->id(),
                ]);

                // Log activity
                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => auth()->id(),
                    'action' => 'created',
                    'notes' => 'Tiket dibuat',
                ]);

                return $ticket;
            });

            // Flash message
            session()->flash('success', 'Tiket berhasil dibuat dengan nomor: ' . $ticket->ticket_number);
            
            // PERBAIKAN: Pakai redirectRoute dari Livewire
            return $this->redirectRoute('tickets.detail', ['ticket' => $ticket->id], navigate: false);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation error akan otomatis ditampilkan
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error creating ticket: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan saat membuat tiket. Silakan coba lagi.');
        }
    }

    public function render()
    {
        return view('livewire.tickets.ticket-create', [
            'categories' => Category::all(),
            'priorities' => TicketPriority::cases(),
        ]);
    }
}