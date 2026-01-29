<div class="space-y-6" wire:poll.visible.10s>
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Administrator</h1>
        <p class="text-gray-600 mt-1">Overview sistem helpdesk · Auto-refresh setiap 10 detik</p>
    </div>

    <!-- Main Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Tiket</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_tickets'] }}</p>
                </div>
                <div class="p-3 bg-gray-100 rounded-full">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Tiket Terbuka</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['open_tickets'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Sedang Dikerjakan</p>
                    <p class="text-3xl font-bold text-orange-600 mt-2">{{ $stats['in_progress'] }}</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-full">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>
        </div>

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
    </div>

    <!-- Charts & Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Tickets by Status -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Tiket Berdasarkan Status</h2>
            </div>
            <div class="p-6 space-y-4">
                @foreach($ticketsByStatus as $status => $count)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700 capitalize">{{ $status }}</span>
                            <span class="text-gray-600">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stats['total_tickets'] > 0 ? ($count / $stats['total_tickets'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- IT Support Performance -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Performa IT Support</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($itSupportPerformance as $itSupport)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $itSupport->name }}</p>
                                    <div class="flex gap-4 mt-2 text-sm text-gray-600">
                                        <span>Total: {{ $itSupport->assigned_tickets_count }}</span>
                                        <span>Aktif: {{ $itSupport->active_tickets }}</span>
                                        <span>Selesai: {{ $itSupport->solved_tickets }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @php
                                        $percentage = $itSupport->assigned_tickets_count > 0 
                                            ? round(($itSupport->solved_tickets / $itSupport->assigned_tickets_count) * 100) 
                                            : 0;
                                    @endphp
                                    <span class="text-2xl font-bold text-blue-600">{{ $percentage }}%</span>
                                    <p class="text-xs text-gray-500">Completion Rate</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tickets -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Tiket Terbaru</h2>
                <a href="{{ route('tickets.index') }}" wire:navigate class="text-sm text-blue-600 hover:text-blue-800">
                    Lihat Semua →
                </a>
            </div>
        </div>
        <div class="p-6">
            @if($recentTickets->isEmpty())
                <p class="text-gray-500 text-center py-8">Belum ada tiket</p>
            @else
                <div class="space-y-4">
                    @foreach($recentTickets as $ticket)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <a href="{{ route('tickets.detail', $ticket->id) }}" wire:navigate class="text-blue-600 hover:text-blue-800 font-medium">
                                        #{{ $ticket->ticket_number }}
                                    </a>
                                    <h3 class="text-gray-900 font-medium mt-1">{{ $ticket->title }}</h3>
                                    <div class="flex items-center gap-3 mt-2 text-sm text-gray-500">
                                        <span>{{ $ticket->user->name }}</span>
                                        <span>•</span>
                                        <span>{{ $ticket->category->name }}</span>
                                        @if($ticket->assignedUser)
                                            <span>•</span>
                                            <span>Assigned: {{ $ticket->assignedUser->name }}</span>
                                        @endif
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
</div>