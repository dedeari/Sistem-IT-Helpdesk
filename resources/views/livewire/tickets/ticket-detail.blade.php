<div>
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('tickets.index') }}" 
           class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Tiket
        </a>
    </div>

    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $ticket->title }}</h1>
                    @php
                        $statusColors = [
                            'open' => 'bg-yellow-100 text-yellow-800',
                            'assigned' => 'bg-blue-100 text-blue-800',
                            'in_progress' => 'bg-indigo-100 text-indigo-800',
                            'solved' => 'bg-green-100 text-green-800',
                            'closed' => 'bg-gray-100 text-gray-800',
                            'reopened' => 'bg-orange-100 text-orange-800',
                        ];
                        $statusColor = $statusColors[$ticket->status->value] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColor }}">
                        {{ $ticket->status->label() }}
                    </span>
                </div>
                
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span class="font-medium text-gray-700">{{ $ticket->ticket_number }}</span>
                    <span>•</span>
                    <span>Dibuat {{ $ticket->created_at->diffForHumans() }}</span>
                    <span>•</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        {{ $ticket->category->name }}
                    </span>
                </div>
            </div>

            <!-- Priority Badge -->
            <div>
                @php
                    $priorityColors = [
                        'low' => 'bg-gray-100 text-gray-800',
                        'medium' => 'bg-blue-100 text-blue-800',
                        'high' => 'bg-orange-100 text-orange-800',
                        'urgent' => 'bg-red-100 text-red-800',
                    ];
                    $priorityColor = $priorityColors[$ticket->priority->value] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $priorityColor }}">
                    Prioritas: {{ $ticket->priority->label() }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Masalah</h2>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {{ $ticket->description }}
                </div>
            </div>

            <!-- Comments Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Komentar & Diskusi</h2>

                <!-- Comment Form -->
                @if(!in_array($ticket->status->value, ['closed']))
                    <form wire:submit.prevent="addComment" class="mb-6">
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tambah Komentar</label>
                            <textarea 
                                wire:model="comment"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Tulis komentar Anda..."></textarea>
                            @error('comment')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" 
                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Kirim Komentar
                        </button>
                    </form>
                @endif

                <!-- Comments List -->
                <div class="space-y-4">
                    @forelse($ticket->comments as $comment)
                        <div class="flex gap-3 pb-4 border-b border-gray-100 last:border-0">
                            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-medium text-gray-900">{{ $comment->user->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    @if($comment->user->role->value !== 'user')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $comment->user->role->label() }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-700">{{ $comment->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">Belum ada komentar</p>
                    @endforelse
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Aktivitas</h2>
                <div class="space-y-4">
                    @forelse($ticket->logs as $log)
                        <div class="flex gap-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                            <div class="flex-1 pb-4">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-medium text-gray-900">{{ $log->user->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-gray-600">{{ $log->notes }}</p>
                                @if($log->old_value && $log->new_value)
                                    <p class="text-xs text-gray-500 mt-1">
                                        Status: <span class="font-medium">{{ $log->old_value }}</span> → <span class="font-medium">{{ $log->new_value }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">Belum ada aktivitas</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Ticket Info -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Informasi Tiket</h3>
                
                <div class="space-y-4">
                    <!-- Pembuat -->
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Pembuat Tiket</label>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $ticket->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $ticket->user->email }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned To -->
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Ditugaskan Kepada</label>
                        @if($ticket->assignedUser)
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                    {{ strtoupper(substr($ticket->assignedUser->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $ticket->assignedUser->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $ticket->assignedUser->email }}</div>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic">Belum ditugaskan</p>
                        @endif
                    </div>

                    <!-- Duration Info -->
                    @if($durations['response_time'])
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Waktu Respons</label>
                            <p class="text-sm font-medium text-gray-900">{{ $durations['response_time']['formatted'] }}</p>
                        </div>
                    @endif

                    @if($durations['resolution_time'])
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Waktu Penyelesaian</label>
                            <p class="text-sm font-medium text-gray-900">{{ $durations['resolution_time']['formatted'] }}</p>
                        </div>
                    @endif

                    @if($durations['total_time'])
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Total Waktu</label>
                            <p class="text-sm font-medium text-gray-900">{{ $durations['total_time']['formatted'] }}</p>
                        </div>
                    @endif

                    <!-- Created/Updated -->
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Dibuat</label>
                        <p class="text-sm text-gray-900">{{ $ticket->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Terakhir Diupdate</label>
                        <p class="text-sm text-gray-900">{{ $ticket->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Actions - ONLY SHOW IF USER HAS ANY PERMISSION -->
            @php
                $canAssign = auth()->user()->can('assign', $ticket);
                $canUpdateStatus = auth()->user()->can('updateStatus', $ticket);
                $canClose = auth()->user()->can('close', $ticket);
                $canReopen = auth()->user()->can('reopen', $ticket);
                
                $hasAnyPermission = $canAssign || $canUpdateStatus || $canClose || $canReopen;
            @endphp

            @if($hasAnyPermission)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Aksi</h3>
                    
                    <div class="space-y-3">
                        <!-- Assign (for IT Support/Admin) -->
                        @if($canAssign)
                            @if(!$ticket->assignedUser || $ticket->assigned_to !== auth()->id())
                                <livewire:tickets.ticket-assign :ticket="$ticket" :key="'assign-'.$ticket->id" />
                            @endif
                        @endif

                        <!-- Update Status (for IT Support/Admin) -->
                        @if($canUpdateStatus)
                            @if(!in_array($ticket->status->value, ['closed']))
                                <livewire:tickets.ticket-status-update :ticket="$ticket" :key="'status-'.$ticket->id" />
                            @endif
                        @endif

                        <!-- Close Ticket -->
                        @if($canClose)
                            @if(!in_array($ticket->status->value, ['closed']))
                                <button wire:click="closeTicket" 
                                        wire:confirm="Apakah Anda yakin ingin menutup tiket ini?"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Tutup Tiket
                                </button>
                            @endif
                        @endif

                        <!-- Reopen Ticket -->
                        @if($canReopen)
                            @if($ticket->status->value === 'closed')
                                <button wire:click="$set('showReopenModal', true)"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Buka Kembali Tiket
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Reopen Modal -->
    @if($showReopenModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" wire:click="$set('showReopenModal', false)">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white" wire:click.stop>
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Buka Kembali Tiket</h3>
                    
                    <form wire:submit.prevent="reopenTicket">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pembukaan Kembali *</label>
                            <textarea 
                                wire:model="reopenReason"
                                rows="4"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Jelaskan alasan mengapa tiket perlu dibuka kembali..."></textarea>
                            @error('reopenReason')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="button" 
                                    wire:click="$set('showReopenModal', false)"
                                    class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="flex-1 px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition">
                                Buka Kembali
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>