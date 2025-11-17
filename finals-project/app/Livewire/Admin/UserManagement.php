<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public ?User $selectedUser = null;
    public bool $showModal = false;

    protected $rules = [
        'selectedUser.role' => 'required|string|in:admin,user',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function viewUser(int $userId): void
    {
        $this->selectedUser = User::with('employer', 'employeeProfile')->findOrFail($userId);
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->reset(['showModal', 'selectedUser']);
    }

    public function activateUser(int $userId): void
    {
        $user = User::findOrFail($userId);
        $prefs = $user->preferences ?? [];
        $prefs['account_status'] = 'active';
        $user->preferences = $prefs;
        $user->save();

        session()->flash('status', 'User activated.');
    }

    public function deactivateUser(int $userId): void
    {
        $user = User::findOrFail($userId);
        $prefs = $user->preferences ?? [];
        $prefs['account_status'] = 'inactive';
        $user->preferences = $prefs;
        $user->save();

        session()->flash('status', 'User deactivated.');
    }

    public function changeRole(int $userId, string $role): void
    {
        $user = User::findOrFail($userId);
        $user->role = $role;
        $user->save();

        session()->flash('status', 'Role updated.');
    }

    public function resetPassword(int $userId): void
    {
        $this->dispatch('notify', message: 'Password reset link sent to user ID '.$userId);
    }

    public function render()
    {
        $users = User::query()
            ->when($this->roleFilter, fn ($q) => $q->where('user_type', $this->roleFilter))
            ->when($this->search, function ($query) {
                $query->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
        ])->layout('layouts.admin', ['title' => 'User Management']);
    }
}
