@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h2>Dashboard</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Welcome back, {{ auth()->user()->name }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('departments.index') }}" class="btn-primary">
            <i class="fas fa-building"></i> Browse Departments
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;color:#2563eb;margin-bottom:12px;"><i class="fas fa-folder"></i></div>
        <div class="stat-value">{{ number_format($totalFolders) }}</div>
        <div class="stat-label">Total Folders</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#d1fae5;color:#059669;margin-bottom:12px;"><i class="fas fa-file"></i></div>
        <div class="stat-value">{{ number_format($totalFiles) }}</div>
        <div class="stat-label">Total Files</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;color:#d97706;margin-bottom:12px;"><i class="fas fa-database"></i></div>
        <div class="stat-value">{{ $totalStorage > 1073741824 ? number_format($totalStorage / 1073741824, 1) . ' GB' : number_format($totalStorage / 1048576, 1) . ' MB' }}</div>
        <div class="stat-label">Storage Used</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fce7f3;color:#db2777;margin-bottom:12px;"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ number_format($totalUsers) }}</div>
        <div class="stat-label">Team Members</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
    <div>
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-bottom:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h5 style="font-size:16px;font-weight:600;margin:0;">Recent Files</h5>
                <a href="{{ route('departments.index') }}" style="font-size:13px;color:#2563eb;text-decoration:none;">View All</a>
            </div>

            @if($recentFiles->count() > 0)
                @foreach($recentFiles as $file)
                <div class="file-item" data-id="{{ $file->id }}" onclick="window.location='{{ route('files.show', $file) }}'">
                    <div class="file-icon"><i class="fas {{ $file->icon }}"></i></div>
                    <div class="file-info">
                        <div class="file-name">{{ $file->original_name }}</div>
                        <div class="file-meta">{{ $file->size_for_humans }} &middot; {{ $file->uploader?->name ?? 'Unknown' }} &middot; {{ $file->created_at->diffForHumans() }}</div>
                    </div>
                    <i class="far fa-star star-icon" data-file-id="{{ $file->id }}" style="color:#94a3b8;cursor:pointer;" onclick="event.stopPropagation();toggleStar({{ $file->id }})"></i>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-file"></i>
                    <h4>No files yet</h4>
                    <p>Upload files to get started</p>
                </div>
            @endif
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h5 style="font-size:16px;font-weight:600;margin:0;">Department Overview</h5>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(180px, 1fr));gap:12px;">
                @foreach($departmentStats as $dept)
                <a href="{{ route('departments.show', $dept) }}" style="text-decoration:none;color:inherit;display:block;">
                    <div style="padding:12px;border:1px solid #e5e7eb;border-radius:8px;text-align:center;transition:all 0.2s;"
                         onmouseover="this.style.borderColor='{{ $dept->color }}';this.style.background='#f8fafc';"
                         onmouseout="this.style.borderColor='#e5e7eb';this.style.background='transparent';">
                        <div style="font-size:24px;margin-bottom:4px;">{{ $dept->icon ? "<i class='fas fa-{$dept->icon}' style='color:{$dept->color}'></i>" : '📁' }}</div>
                        <div style="font-size:13px;font-weight:600;">{{ $dept->name }}</div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $dept->files_count }} files &middot; {{ $dept->folders_count }} folders</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div>
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-bottom:24px;">
            <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Recent Activity</h5>
            @if($recentActivities->count() > 0)
                <div class="activity-timeline">
                    @foreach($recentActivities as $activity)
                    <div class="activity-item">
                        <div class="activity-text">
                            <strong>{{ $activity->user?->name ?? 'System' }}</strong>
                            {{ $activity->description }}
                        </div>
                        <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state" style="padding:30px 20px;">
                    <i class="fas fa-history" style="font-size:32px;"></i>
                    <p style="font-size:13px;">No recent activity</p>
                </div>
            @endif
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
            <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">My Files</h5>
            @if($myFiles->count() > 0)
                @foreach($myFiles as $file)
                <div class="file-item" data-id="{{ $file->id }}" onclick="window.location='{{ route('files.show', $file) }}'" style="margin-bottom:4px;padding:8px 12px;">
                    <div class="file-icon" style="width:28px;height:28px;font-size:12px;"><i class="fas {{ $file->icon }}"></i></div>
                    <div class="file-info">
                        <div class="file-name" style="font-size:13px;">{{ $file->original_name }}</div>
                        <div class="file-meta">{{ $file->size_for_humans }}</div>
                    </div>
                </div>
                @endforeach
            @else
                <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">No files uploaded yet</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $.get('{{ route('dashboard.analytics') }}', function(data) {
        console.log('Analytics loaded:', data);
    });
});
</script>
@endpush
