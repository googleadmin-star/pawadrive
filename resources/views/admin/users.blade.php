@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="page-header">
    <div>
        <h2>User Management</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Manage platform users and their roles</p>
    </div>
    <button class="btn-primary" onclick="new bootstrap.Modal(document.getElementById('createUserModal')).show()">
        <i class="fas fa-plus"></i> Add User
    </button>
</div>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;">
    <table style="width:100%;font-size:14px;">
        <thead>
            <tr style="background:#f8fafc;border-bottom:2px solid #e5e7eb;">
                <th style="text-align:left;padding:12px 16px;font-weight:600;">User</th>
                <th style="text-align:left;padding:12px 16px;font-weight:600;">Email</th>
                <th style="text-align:left;padding:12px 16px;font-weight:600;">Role</th>
                <th style="text-align:left;padding:12px 16px;font-weight:600;">Departments</th>
                <th style="text-align:left;padding:12px 16px;font-weight:600;">Status</th>
                <th style="text-align:left;padding:12px 16px;font-weight:600;">Last Login</th>
                <th style="text-align:right;padding:12px 16px;font-weight:600;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:12px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=2563eb&color=fff&size=32' }}" style="width:32px;height:32px;border-radius:50%;">
                        <span style="font-weight:500;">{{ $user->name }}</span>
                    </div>
                </td>
                <td style="padding:12px 16px;color:#64748b;">{{ $user->email }}</td>
                <td style="padding:12px 16px;">
                    <span class="badge-department" style="background:{{ $user->isSuperAdmin() ? '#fef3c7' : '#dbeafe' }};color:{{ $user->isSuperAdmin() ? '#d97706' : '#2563eb' }};">
                        {{ $user->isSuperAdmin() ? 'Super Admin' : ucfirst($user->role) }}
                    </span>
                </td>
                <td style="padding:12px 16px;color:#64748b;">
                    {{ $user->departments->pluck('name')->implode(', ') ?: 'N/A' }}
                </td>
                <td style="padding:12px 16px;">
                    <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 10px;border-radius:20px;font-size:12px;{{ $user->is_active ? 'background:#d1fae5;color:#059669;' : 'background:#fee2e2;color:#dc2626;' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td style="padding:12px 16px;color:#94a3b8;font-size:13px;">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</td>
                <td style="padding:12px 16px;text-align:right;">
                    <button class="btn-secondary" style="padding:4px 12px;font-size:12px;" onclick="editUser({{ $user->id }})">
                        <i class="fas fa-edit"></i>
                    </button>
                    @if(!$user->isSuperAdmin() || $user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.delete', $user) }}" style="display:inline;" onsubmit="return confirm('Delete this user?')">
                        @csrf @method('DELETE')
                        <button class="btn-secondary" style="padding:4px 12px;font-size:12px;color:#dc2626;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $users->links() }}</div>

<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header" style="border:none;padding:20px 24px 0;">
                <h5 class="modal-title" style="font-weight:600;">Create New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.create') }}">
                @csrf
                <div class="modal-body" style="padding:16px 24px;">
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Full Name</label>
                        <input type="text" name="name" class="form-control" style="border-radius:8px;" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Email (@bowdi.org)</label>
                        <input type="email" name="email" class="form-control" style="border-radius:8px;" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Password</label>
                        <input type="password" name="password" class="form-control" style="border-radius:8px;" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Role</label>
                        <select name="role" class="form-select" style="border-radius:8px;">
                            <option value="staff">Staff</option>
                            <option value="department_admin">Department Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Department</label>
                        <select name="department_id" class="form-select" style="border-radius:8px;">
                            <option value="">None</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:0 24px 20px;">
                    <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
