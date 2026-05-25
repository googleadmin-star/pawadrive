@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h2>Admin Dashboard</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">System overview and management</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(160px, 1fr));gap:16px;margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-value" style="color:#2563eb;">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Users</div>
        <div style="font-size:11px;color:#94a3b8;">{{ $stats['active_users'] }} active</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#059669;">{{ $stats['total_departments'] }}</div>
        <div class="stat-label">Departments</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#d97706;">{{ $stats['total_folders'] }}</div>
        <div class="stat-label">Folders</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#db2777;">{{ $stats['total_files'] }}</div>
        <div class="stat-label">Files</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#7c3aed;">{{ $stats['total_shares'] }}</div>
        <div class="stat-label">Active Shares</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#0891b2;">{{ $stats['external_shares'] }}</div>
        <div class="stat-label">External Shares</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
        <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Storage by Department</h5>
        <table style="width:100%;font-size:13px;">
            <thead>
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <th style="text-align:left;padding:8px 0;color:#64748b;">Department</th>
                    <th style="text-align:right;padding:8px 0;color:#64748b;">Files</th>
                    <th style="text-align:right;padding:8px 0;color:#64748b;">Storage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($storageByDepartment as $dept)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:8px 0;">
                        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $dept->color }};margin-right:8px;"></span>
                        {{ $dept->name }}
                    </td>
                    <td style="text-align:right;padding:8px 0;">{{ $dept->files_count }}</td>
                    <td style="text-align:right;padding:8px 0;">{{ $dept->storage_used > 1048576 ? number_format($dept->storage_used / 1048576, 1) . ' MB' : number_format($dept->storage_used / 1024, 1) . ' KB' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
        <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Recent Audit Logs</h5>
        <div style="max-height:300px;overflow-y:auto;">
            @foreach($recentActivities as $log)
            <div style="padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                <div><strong>{{ $log->user_name ?? 'System' }}</strong> {{ $log->description }}</div>
                <div style="font-size:11px;color:#94a3b8;">{{ $log->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div style="margin-top:24px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
    <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Quick Actions</h5>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('admin.users') }}" class="btn-primary"><i class="fas fa-users"></i> Manage Users</a>
        <a href="{{ route('admin.departments') }}" class="btn-secondary"><i class="fas fa-building"></i> Manage Departments</a>
        <a href="{{ route('admin.audit-logs') }}" class="btn-secondary"><i class="fas fa-clipboard-list"></i> View Audit Logs</a>
        <a href="{{ route('admin.workspace') }}" class="btn-secondary"><i class="fas fa-cloud"></i> Workspace Integration</a>
        <a href="{{ route('admin.settings') }}" class="btn-secondary"><i class="fas fa-sliders-h"></i> Settings</a>
        <a href="{{ route('admin.security') }}" class="btn-secondary"><i class="fas fa-shield-alt"></i> Security</a>
    </div>
</div>
@endsection
