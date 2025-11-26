<div class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">User management</h1>
            <p class="muted" style="margin:0;">Search, filter, and administrate employees and employers.</p>
        </div>
        <input type="text" wire:model.live="search" placeholder="Search by name or email"
            style="flex:1;min-width:220px;padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        <div class="bridge-dropdown">
            <button type="button" class="chip bridge-dropdown-trigger" style="background:rgba(255,255,255,0.08);">
                {{ $roleFilter ? ucfirst($roleFilter).'s' : 'All roles' }}
            </button>
            <div class="bridge-dropdown-menu" style="min-width:180px;">
                <button type="button" wire:click="setRoleFilter('')">All roles</button>
                <button type="button" wire:click="setRoleFilter('employee')" @if($roleFilter==='employee') style="background:rgba(255,255,255,0.08);" @endif>Employees</button>
                <button type="button" wire:click="setRoleFilter('employer')" @if($roleFilter==='employer') style="background:rgba(255,255,255,0.08);" @endif>Employers</button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td style="padding:0.6rem 0;">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role === 'admin' ? 'Admin' : ucfirst($user->user_type ?? 'Applicant') }}</td>
                        <td>{{ $user->is_suspended ? 'Inactive' : 'Active' }}</td>
                        <td style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            <button class="chip" wire:click="viewUser({{ $user->id }})">View</button>
                            @if ($user->is_suspended)
                                <button class="chip" wire:click="activateUser({{ $user->id }})">Activate</button>
                            @else
                                <button class="chip" wire:click="deactivateUser({{ $user->id }})">Deactivate</button>
                            @endif
                            <button class="chip" wire:click="toggleAdmin({{ $user->id }})">
                                {{ $user->role === 'admin' ? 'Remove Admin' : 'Make Admin' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:1rem 0;">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

    @if ($showModal && $selectedUser)
        <div style="position:fixed;inset:0;background:rgba(0,0,0,0.7);display:flex;align-items:center;justify-content:center;z-index:60;">
            <div class="glass" style="width:100%;max-width:520px;padding:1.5rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 style="margin:0;">{{ $selectedUser->name }}</h2>
                    <button wire:click="closeModal" style="border:none;background:transparent;color:#fff;font-size:1.4rem;">×</button>
                </div>
                <p class="muted">{{ $selectedUser->email }}</p>
                <p>Role: {{ $selectedUser->role === 'admin' ? 'Admin' : ucfirst($selectedUser->user_type ?? 'Applicant') }}</p>
                <p>Account status: {{ $selectedUser->is_suspended ? 'inactive' : 'active' }}</p>
                <p>Joined: {{ optional($selectedUser->created_at)->toFormattedDateString() }}</p>
                <p>Notes: {{ $selectedUser->preferences['notes'] ?? 'N/A' }}</p>
            </div>
        </div>
    @endif
</div>
