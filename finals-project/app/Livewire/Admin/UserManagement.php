<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public ?User $selectedUser = null;
    public bool $showModal = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setRoleFilter(?string $role = null): void
    {
        $this->roleFilter = $role ?? '';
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
        $user->is_suspended = false;
        $prefs = $user->preferences ?? [];
        $prefs['account_status'] = 'active';
        $user->preferences = $prefs;
        $user->save();

        session()->flash('status', 'User activated.');
    }

    public function deactivateUser(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->is_suspended = true;
        $prefs = $user->preferences ?? [];
        $prefs['account_status'] = 'inactive';
        $user->preferences = $prefs;
        $user->save();

        session()->flash('status', 'User deactivated.');
    }

    public function toggleAdmin(int $userId): void
    {
        $user = User::findOrFail($userId);
        $prefs = $user->preferences ?? [];

        if ($user->role === 'admin') {
            if (auth()->id() === $user->id) {
                session()->flash('status', 'You cannot remove admin access from your own account.');

                return;
            }

            $previousRole = $prefs['previous_role'] ?? ($user->user_type === User::TYPE_EMPLOYER ? 'employer' : 'applicant');
            unset($prefs['previous_role']);

            $user->role = $previousRole;
            $user->preferences = $prefs;
            $user->save();

            session()->flash('status', 'Admin role removed.');

            return;
        }

        $prefs['previous_role'] = $user->role;
        $user->role = 'admin';
        $user->preferences = $prefs;
        $user->save();

        session()->flash('status', 'User promoted to admin.');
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
