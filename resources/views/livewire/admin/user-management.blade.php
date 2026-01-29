<div>
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
                <p class="mt-1 text-sm text-gray-500">Kelola pengguna sistem helpdesk</p>
            </div>
            
            <button wire:click="openCreateModal" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah User Baru
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari User</label>
                <input type="text" 
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari nama, email, atau department..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filter Role</label>
                <select wire:model.live="filterRole"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terdaftar</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $colors = ['admin' => 'bg-purple-100 text-purple-800', 'it_support' => 'bg-blue-100 text-blue-800', 'user' => 'bg-gray-100 text-gray-800'];
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colors[$user->role->value] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $user->role->label() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $user->department ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $user->phone ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right text-sm">
                            <button wire:click="openEditModal({{ $user->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                            @if($user->id !== auth()->id())
                                <button wire:click="confirmDelete({{ $user->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada user</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($users->hasPages())
            <div class="px-6 py-4 border-t">{{ $users->links() }}</div>
        @endif
    </div>

    <!-- Modals: Create, Edit, Delete -->
    @if($showCreateModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center" wire:click="$set('showCreateModal', false)">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4" wire:click.stop>
            <h3 class="text-lg font-bold mb-4">Tambah User Baru</h3>
            <form wire:submit.prevent="createUser" class="space-y-3">
                <div><input type="text" wire:model="createName" placeholder="Nama *" class="w-full px-3 py-2 border rounded-lg">@error('createName')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><input type="email" wire:model="createEmail" placeholder="Email *" class="w-full px-3 py-2 border rounded-lg">@error('createEmail')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><input type="password" wire:model="createPassword" placeholder="Password *" class="w-full px-3 py-2 border rounded-lg">@error('createPassword')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><input type="password" wire:model="createPasswordConfirmation" placeholder="Konfirmasi Password *" class="w-full px-3 py-2 border rounded-lg"></div>
                <div><select wire:model="createRole" class="w-full px-3 py-2 border rounded-lg">@foreach($roles as $r)<option value="{{ $r->value }}">{{ $r->label() }}</option>@endforeach</select></div>
                <div><input type="text" wire:model="createDepartment" placeholder="Department" class="w-full px-3 py-2 border rounded-lg"></div>
                <div><input type="text" wire:model="createPhone" placeholder="Phone" class="w-full px-3 py-2 border rounded-lg"></div>
                <div class="flex gap-3"><button type="button" wire:click="$set('showCreateModal', false)" class="flex-1 px-4 py-2 bg-gray-100 rounded-lg">Batal</button><button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button></div>
            </form>
        </div>
    </div>
    @endif

    @if($showEditModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center" wire:click="$set('showEditModal', false)">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4" wire:click.stop>
            <h3 class="text-lg font-bold mb-4">Edit User</h3>
            <form wire:submit.prevent="updateUser" class="space-y-3">
                <div><input type="text" wire:model="editName" class="w-full px-3 py-2 border rounded-lg">@error('editName')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><input type="email" wire:model="editEmail" class="w-full px-3 py-2 border rounded-lg">@error('editEmail')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><select wire:model="editRole" class="w-full px-3 py-2 border rounded-lg">@foreach($roles as $r)<option value="{{ $r->value }}">{{ $r->label() }}</option>@endforeach</select></div>
                <div><input type="text" wire:model="editDepartment" placeholder="Department" class="w-full px-3 py-2 border rounded-lg"></div>
                <div><input type="text" wire:model="editPhone" placeholder="Phone" class="w-full px-3 py-2 border rounded-lg"></div>
                <div class="flex gap-3"><button type="button" wire:click="$set('showEditModal', false)" class="flex-1 px-4 py-2 bg-gray-100 rounded-lg">Batal</button><button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg">Update</button></div>
            </form>
        </div>
    </div>
    @endif

    @if($showDeleteModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center" wire:click="$set('showDeleteModal', false)">
        <div class="bg-white rounded-lg p-6 w-96 mx-4" wire:click.stop>
            <div class="text-center">
                <div class="w-12 h-12 bg-red-100 rounded-full mx-auto flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <h3 class="text-lg font-bold">Hapus User</h3>
                <p class="text-sm text-gray-500 mt-2">Hapus <strong>{{ $deleteUserName }}</strong>? Tidak bisa dibatalkan.</p>
                <div class="flex gap-3 mt-6"><button wire:click="$set('showDeleteModal', false)" class="flex-1 px-4 py-2 bg-gray-100 rounded-lg">Batal</button><button wire:click="deleteUser" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg">Hapus</button></div>
            </div>
        </div>
    </div>
    @endif
</div>