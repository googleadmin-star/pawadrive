@extends('layouts.app')

@section('title', 'Sharing Approvals')

@section('content')
<div class="page-header">
    <div>
        <h2>Sharing Approvals</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Review and manage external sharing requests</p>
    </div>
</div>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;">
    <table style="width:100%;font-size:13px;">
        <thead>
            <tr style="background:#f8fafc;border-bottom:2px solid #e5e7eb;">
                <th style="text-align:left;padding:10px 14px;">File</th>
                <th style="text-align:left;padding:10px 14px;">Shared With</th>
                <th style="text-align:left;padding:10px 14px;">Permission</th>
                <th style="text-align:left;padding:10px 14px;">Granted By</th>
                <th style="text-align:left;padding:10px 14px;">Date</th>
                <th style="text-align:left;padding:10px 14px;">Expires</th>
                <th style="text-align:right;padding:10px 14px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendingApprovals as $perm)
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:10px 14px;">{{ $perm->file?->original_name ?? 'N/A' }}</td>
                <td style="padding:10px 14px;">{{ $perm->user?->email ?? 'External' }}</td>
                <td style="padding:10px 14px;"><span class="badge-department" style="background:#dbeafe;color:#2563eb;font-size:11px;">{{ ucfirst($perm->permission_level) }}</span></td>
                <td style="padding:10px 14px;">{{ $perm->granter?->name ?? 'N/A' }}</td>
                <td style="padding:10px 14px;color:#64748b;">{{ $perm->created_at->format('M d, Y') }}</td>
                <td style="padding:10px 14px;color:{{ $perm->expires_at && $perm->expires_at->isPast() ? '#dc2626' : '#64748b' }};">
                    {{ $perm->expires_at ? $perm->expires_at->diffForHumans() : 'Never' }}
                </td>
                <td style="padding:10px 14px;text-align:right;">
                    <form method="POST" action="{{ route('admin.sharing.revoke', $perm) }}" onsubmit="return confirm('Revoke this share?')">
                        @csrf
                        <button type="submit" class="btn-secondary" style="padding:4px 10px;font-size:12px;color:#dc2626;">
                            <i class="fas fa-ban"></i> Revoke
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:40px;text-align:center;color:#94a3b8;">No pending sharing approvals</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style="margin-top:16px;">{{ $pendingApprovals->links() }}</div>
@endsection
