<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('User Management')]
class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterRole = '';
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $showCreateModal = false;
    
    // Edit user properties
    public $editUserId;
    public $editName = '';
    public $editEmail = '';
    public $editRole = '';
    public $editDepartment = '';
    public $editPhone = '';
    
    // Create user properties
    public $createName = '';
    public $createEmail = '';
    public $createPassword = '';
    public $createPasswordConfirmation = '';
    public $createRole = 'user';
    public $createDepartment = '';
    public $createPhone = '';
    
    // Delete user
    public $deleteUserId;
    public $deleteUserName = '';

    #[On('userUpdated')]
    #[On('refreshUserManagement')]
    public function refresh()
    {
        // Auto refresh when events are dispatched
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function openEditModal($userId)
    {
        $user = User::findOrFail($userId);
        
        $this->editUserId = $user->id;
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = $user->role->value;
        $this->editDepartment = $user->department ?? '';
        $this->editPhone = $user->phone ?? '';
        
        $this->showEditModal = true;
    }

    public function updateUser()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editEmail' => 'required|email|unique:users,email,' . $this->editUserId,
            'editRole' => 'required|in:admin,it_support,user',
            'editDepartment' => 'nullable|string|max:255',
            'editPhone' => 'nullable|string|max:20',
        ], [
            'editName.required' => 'Nama harus diisi',
            'editEmail.required' => 'Email harus diisi',
            'editEmail.email' => 'Format email tidak valid',
            'editEmail.unique' => 'Email sudah digunakan',
            'editRole.required' => 'Role harus dipilih',
        ]);

        $user = User::findOrFail($this->editUserId);
        
        $user->update([
            'name' => $this->editName,
            'email' => $this->editEmail,
            'role' => $this->editRole,
            'department' => $this->editDepartment,
            'phone' => $this->editPhone,
        ]);

        $this->showEditModal = false;
        $this->reset(['editUserId', 'editName', 'editEmail', 'editRole', 'editDepartment', 'editPhone']);
        
        session()->flash('success', 'User berhasil diupdate');
        $this->dispatch('userUpdated');
    }

    public function openCreateModal()
    {
        $this->reset(['createName', 'createEmail', 'createPassword', 'createPasswordConfirmation', 'createRole', 'createDepartment', 'createPhone']);
        $this->showCreateModal = true;
    }

    public function createUser()
    {
        $this->validate([
            'createName' => 'required|string|max:255',
            'createEmail' => 'required|email|unique:users,email',
            'createPassword' => 'required|min:8|confirmed',
            'createRole' => 'required|in:admin,it_support,user',
            'createDepartment' => 'nullable|string|max:255',
            'createPhone' => 'nullable|string|max:20',
        ], [
            'createName.required' => 'Nama harus diisi',
            'createEmail.required' => 'Email harus diisi',
            'createEmail.email' => 'Format email tidak valid',
            'createEmail.unique' => 'Email sudah digunakan',
            'createPassword.required' => 'Password harus diisi',
            'createPassword.min' => 'Password minimal 8 karakter',
            'createPassword.confirmed' => 'Konfirmasi password tidak cocok',
            'createRole.required' => 'Role harus dipilih',
        ]);

        User::create([
            'name' => $this->createName,
            'email' => $this->createEmail,
            'password' => Hash::make($this->createPassword),
            'role' => $this->createRole,
            'department' => $this->createDepartment,
            'phone' => $this->createPhone,
        ]);

        $this->showCreateModal = false;
        $this->reset(['createName', 'createEmail', 'createPassword', 'createPasswordConfirmation', 'createRole', 'createDepartment', 'createPhone']);
        
        session()->flash('success', 'User baru berhasil dibuat');
        $this->dispatch('userUpdated');
    }

    public function confirmDelete($userId)
    {
        $user = User::findOrFail($userId);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak bisa menghapus akun sendiri');
            return;
        }
        
        $this->deleteUserId = $user->id;
        $this->deleteUserName = $user->name;
        $this->showDeleteModal = true;
    }

    public function deleteUser()
    {
        $user = User::findOrFail($this->deleteUserId);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak bisa menghapus akun sendiri');
            $this->showDeleteModal = false;
            return;
        }
        
        $user->delete();
        
        $this->showDeleteModal = false;
        $this->reset(['deleteUserId', 'deleteUserName']);
        
        session()->flash('success', 'User berhasil dihapus');
        $this->dispatch('userUpdated');
    }

    public function render()
    {
        $query = User::query();

        // Filter by role
        if ($this->filterRole) {
            $query->where('role', $this->filterRole);
        }

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('department', 'like', '%' . $this->search . '%');
            });
        }

        $users = $query->latest()->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
            'roles' => UserRole::cases(),
        ]);
    }
}