@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="page-header">
    <div>
        <h2>Audit Logs</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Monitor all platform activities</p>
    </div>
</div>

<form method="GET" style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;align-items:center;">
    <select name="action" style="padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;">
        <option value="">All Actions</option>
        @foreach($actions as $action)
        <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
        @endforeach
    </select>
    <select name="severity" style="padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;">
        <option value="">All Severities</option>
        <option value="info" {{ request('severity') === 'info' ? 'selected' : '' }}>Info</option>
        <option value="warning" {{ request('severity') === 'warning' ? 'selected' : '' }}>Warning</option>
        <option value="critical" {{ request('severity') === 'critical' ? 'selected' : '' }}>Critical</option>
    </select>
    <input type="date" name="date_from" value="{{ request('date_from') }}" style="padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;">
    <input type="date" name="date_to" value="{{ request('date_to') }}" style="padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;">
    <button type="submit" class="btn-secondary" style="padding:8px 16px;">Filter</button>
    <a href="{{ route('admin.audit-logs') }}" class="btn-secondary" style="padding:8px 16px;text-decoration:none;">Clear</a>
</form>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow-x:auto;">
    <table style="width:100%;font-size:13px;">
        <thead>
            <tr style="background:#f8fafc;border-bottom:2px solid #e5e7eb;">
                <th style="text-align:left;padding:10px 14px;">Time</th>
                <th style="text-align:left;padding:10px 14px;">User</th>
                <th style="text-align:left;padding:10px 14px;">Action</th>
                <th style="text-align:left;padding:10px 14px;">Entity</th>
                <th style="text-align:left;padding:10px 14px;">Description</th>
                <th style="text-align:left;padding:10px 14px;">Severity</th>
                <th style="text-align:left;padding:10px 14px;">IP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:10px 14px;white-space:nowrap;">{{ $log->created_at->format('M d, H:i') }}</td>
                <td style="padding:10px 14px;">{{ $log->user_name ?? 'System' }}</td>
                <td style="padding:10px 14px;">
                    <span class="badge-department" style="background:#f1f5f9;color:#475569;font-size:11px;">
                        {{ str_replace('_', ' ', $log->action) }}
                    </span>
                </td>
                <td style="padding:10px 14px;color:#64748b;">{{ $log->entity_type ?? '-' }}</td>
                <td style="padding:10px 14px;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $log->description }}</td>
                <td style="padding:10px 14px;">
                    <span style="display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;
                        {{ $log->severity === 'critical' ? 'background:#fee2e2;color:#dc2626;' : ($log->severity === 'warning' ? 'background:#fef3c7;color:#d97706;' : 'background:#dbeafe;color:#2563eb;') }}">
                        {{ $log->severity }}
                    </span>
                </td>
                <td style="padding:10px 14px;color:#94a3b8;font-size:12px;">{{ $log->ip_address }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:40px;text-align:center;color:#94a3b8;">No audit logs found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $logs->appends(request()->query())->links() }}</div>
@endsection
