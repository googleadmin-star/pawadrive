@extends('layouts.app')

@section('title', 'Workspace Integration')

@section('content')
<div class="page-header">
    <div>
        <h2>Google Workspace Integration</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Manage Google Workspace synchronization settings</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;">
        <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Drive Storage</h5>
        <div style="margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;font-size:13px;color:#64748b;margin-bottom:4px;">
                <span>Used: {{ $quota['usageInDrive'] > 1073741824 ? number_format($quota['usageInDrive'] / 1073741824, 1) . ' GB' : number_format($quota['usageInDrive'] / 1048576, 1) . ' MB' }}</span>
                <span>Total: {{ $quota['limit'] > 1073741824 ? number_format($quota['limit'] / 1073741824, 1) . ' GB' : number_format($quota['limit'] / 1048576, 1) . ' MB' }}</span>
            </div>
            @php $pct = $quota['limit'] > 0 ? min(100, round(($quota['usageInDrive'] / $quota['limit']) * 100)) : 0; @endphp
            <div style="width:100%;height:8px;background:#e5e7eb;border-radius:4px;overflow:hidden;">
                <div style="width:{{ $pct }}%;height:100%;background:{{ $pct > 80 ? '#dc2626' : '#2563eb' }};border-radius:4px;transition:width 0.3s;"></div>
            </div>
            <div style="font-size:12px;color:#94a3b8;margin-top:4px;">{{ $pct }}% used</div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div style="padding:12px;background:#f8fafc;border-radius:8px;text-align:center;">
                <div style="font-size:20px;font-weight:700;">{{ $syncedUsers }}</div>
                <div style="font-size:12px;color:#64748b;">Synced Users</div>
            </div>
            <div style="padding:12px;background:#f8fafc;border-radius:8px;text-align:center;">
                <div style="font-size:20px;font-weight:700;">{{ $syncedGroups }}</div>
                <div style="font-size:12px;color:#64748b;">Synced Groups</div>
            </div>
        </div>
    </div>

    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;">
        <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Synchronization</h5>
        <p style="font-size:13px;color:#64748b;margin-bottom:20px;">Sync users and groups from Google Workspace to keep your directory up to date.</p>

        <form method="POST" action="{{ route('admin.workspace.sync-users') }}" style="margin-bottom:12px;">
            @csrf
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;" onclick="return confirm('Sync all users from Google Workspace?')">
                <i class="fas fa-sync"></i> Sync Users from Google Workspace
            </button>
        </form>

        <form method="POST" action="{{ route('admin.workspace.sync-groups') }}">
            @csrf
            <button type="submit" class="btn-secondary" style="width:100%;justify-content:center;" onclick="return confirm('Sync Google Groups for department mapping?')">
                <i class="fas fa-users"></i> Sync Google Groups
            </button>
        </form>

        <div style="margin-top:20px;padding:12px;background:#f0f7ff;border-radius:8px;font-size:13px;color:#2563eb;">
            <i class="fas fa-info-circle me-2"></i> Ensure your service account credentials are configured in <code>.env</code>
        </div>
    </div>
</div>

<div style="margin-top:24px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;">
    <h5 style="font-size:16px;font-weight:600;margin-bottom:12px;">Configuration</h5>
    <p style="font-size:13px;color:#64748b;margin-bottom:16px;">The following environment variables must be set for Google Workspace integration:</p>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;">
        <div style="padding:8px 12px;background:#f8fafc;border-radius:6px;">
            <code>GOOGLE_CLIENT_ID</code>
        </div>
        <div style="padding:8px 12px;background:#f8fafc;border-radius:6px;">
            <code>GOOGLE_CLIENT_SECRET</code>
        </div>
        <div style="padding:8px 12px;background:#f8fafc;border-radius:6px;">
            <code>GOOGLE_REDIRECT_URI</code>
        </div>
        <div style="padding:8px 12px;background:#f8fafc;border-radius:6px;">
            <code>GOOGLE_SERVICE_ACCOUNT_CREDENTIALS</code>
        </div>
        <div style="padding:8px 12px;background:#f8fafc;border-radius:6px;">
            <code>GOOGLE_WORKSPACE_ADMIN_EMAIL</code>
        </div>
        <div style="padding:8px 12px;background:#f8fafc;border-radius:6px;">
            <code>GOOGLE_DELEGATED_ADMIN</code>
        </div>
    </div>
</div>
@endsection
