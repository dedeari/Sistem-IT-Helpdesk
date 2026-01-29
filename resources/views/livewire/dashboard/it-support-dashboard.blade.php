<div class="space-y-6" wire:poll.visible.10s>
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard IT Support</h1>
            <p class="text-gray-600 mt-1">{{ now()->isoFormat('dddd, D MMMM YYYY') }} · Auto-refresh setiap 10 detik</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500">Rata-rata Resolution Time Bulan Ini</p>
            <p class="text-2xl font-bold text-blue-600">{{ $avgResolutionTime }}</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Assigned Tickets -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ditugaskan</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['assigned'] }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Sedang Dikerjakan</p>
                    <p class="text-3xl font-bold text-orange-600 mt-2">{{ $stats['in_progress'] }}</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-full">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Solved Today -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Selesai Hari Ini</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['solved_today'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Assigned -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Tiket Saya</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_assigned'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Unassigned Tickets Alert -->
    @if($unassignedTickets->isNotEmpty())
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-blue-800">Ada {{ $unassignedTickets->count() }} Tiket Baru Belum Ditangani</h3>
                    <p class="text-sm text-blue-700 mt-1">Tiket-tiket ini masih menunggu untuk di-assign ke IT Support.</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Active Tickets -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Tiket Aktif Saya</h2>
            </div>
            <div class="p-6">
                @if($activeTickets->isEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada tiket aktif</p>
                @else
                    <div class="space-y-4">
                        @foreach($activeTickets as $ticket)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <a href="{{ route('tickets.detail', $ticket->id) }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium">
                                            #{{ $ticket->ticket_number }}
                                        </a>
                                        <h3 class="text-gray-900 font-medium mt-1">{{ Str::limit($ticket->title, 50) }}</h3>
                                        <div class="flex items-center gap-3 mt-2 text-sm text-gray-500">
                                            <span>{{ $ticket->user->name }}</span>
                                            <span>•</span>
                                            <span>{{ $ticket->category->name }}</span>
                                            <span>•</span>
                                            <span>{{ $ticket->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <x-priority-badge :priority="$ticket->priority" />
                                        <x-status-badge :status="$ticket->status" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Unassigned Tickets -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Tiket Baru Belum Ditangani</h2>
            </div>
            <div class="p-6">
                @if($unassignedTickets->isEmpty())
                    <p class="text-gray-500 text-center py-8">Semua tiket sudah ditangani</p>
                @else
                    <div class="space-y-4">
                        @foreach($unassignedTickets as $ticket)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <a href="{{ route('tickets.detail', $ticket->id) }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium">
                                            #{{ $ticket->ticket_number }}
                                        </a>
                                        <h3 class="text-gray-900 font-medium mt-1">{{ Str::limit($ticket->title, 50) }}</h3>
                                        <div class="flex items-center gap-3 mt-2 text-sm text-gray-500">
                                            <span>{{ $ticket->user->name }}</span>
                                            <span>•</span>
                                            <span>{{ $ticket->category->name }}</span>
                                            <span>•</span>
                                            <span>{{ $ticket->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <x-priority-badge :priority="$ticket->priority" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>