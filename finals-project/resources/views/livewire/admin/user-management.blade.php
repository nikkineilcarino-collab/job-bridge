<div class="glass" style="padding:1.25rem;display:flex;flex-direction:column;gap:1rem;">
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <div>
            <h1 style="margin:0;">User management</h1>
            <p class="muted" style="margin:0;">Search, filter, and administrate employees and employers.</p>
        </div>
        <input type="text" wire:model.live="search" placeholder="Search by name or email"
            style="flex:1;min-width:220px;padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
        <select wire:model.live="roleFilter"
            style="padding:0.6rem;border-radius:0.75rem;border:1px solid rgba(148,163,184,0.3);background:transparent;color:#fff;">
            <option value="">All roles</option>
            <option value="employee">Employees</option>
            <option value="employer">Employers</option>
        </select>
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
                        <td>{{ ucfirst($user->user_type ?? 'admin') }}</td>
                        <td>{{ $user->preferences['account_status'] ?? 'active' }}</td>
                        <td style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            <button class="chip" wire:click="viewUser({{ $user->id }})">View</button>
                            <button class="chip" wire:click="activateUser({{ $user->id }})">Activate</button>
                            <button class="chip" wire:click="deactivateUser({{ $user->id }})">Deactivate</button>
                            <button class="chip" wire:click="changeRole({{ $user->id }}, 'admin')">Make Admin</button>
                            <button class="chip" wire:click="resetPassword({{ $user->id }})">Reset Password</button>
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
                <p>Role: {{ ucfirst($selectedUser->user_type ?? 'admin') }}</p>
                <p>Account status: {{ $selectedUser->preferences['account_status'] ?? 'active' }}</p>
                <p>Joined: {{ optional($selectedUser->created_at)->toFormattedDateString() }}</p>
                <p>Notes: {{ $selectedUser->preferences['notes'] ?? 'N/A' }}</p>
            </div>
        </div>
    @endif
</div>
