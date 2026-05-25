@extends('layouts.app')

@section('title', 'Shared')

@section('content')
<div class="page-header">
    <div>
        <h2>Shared Items</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Files and folders shared with you or by you</p>
    </div>
</div>

<div style="margin-bottom:24px;">
    <ul class="nav nav-tabs" style="border-bottom:1px solid #e5e7eb;">
        <li class="nav-item">
            <a class="nav-link active" style="color:#475569;font-weight:500;" href="#sharedWithMe" data-bs-toggle="tab">Shared with Me</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" style="color:#475569;font-weight:500;" href="#sharedByMe" data-bs-toggle="tab">Shared by Me</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" style="color:#475569;font-weight:500;" href="#external" data-bs-toggle="tab">External Shares</a>
        </li>
    </ul>
</div>

<div class="tab-content">
    <div class="tab-pane fade show active" id="sharedWithMe">
        @if($sharedWithMe->count() > 0)
            @foreach($sharedWithMe as $perm)
            <div class="file-item" data-id="{{ $perm->file?->id }}" onclick="window.location='{{ route('files.show', $perm->file) }}'">
                <div class="file-icon"><i class="fas {{ $perm->file?->icon ?? 'fa-file' }}"></i></div>
                <div class="file-info">
                    <div class="file-name">{{ $perm->file?->original_name ?? 'Unknown file' }}</div>
                    <div class="file-meta">
                        Shared by {{ $perm->granter?->name ?? 'Unknown' }} &middot;
                        {{ $perm->permission_level }} access &middot;
                        {{ $perm->created_at->diffForHumans() }}
                    </div>
                </div>
                <span class="badge-department" style="background:#dbeafe;color:#2563eb;">
                    {{ ucfirst($perm->permission_level) }}
                </span>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fas fa-share-alt"></i>
                <h4>No items shared with you</h4>
                <p>When someone shares files with you, they'll appear here</p>
            </div>
        @endif
    </div>

    <div class="tab-pane fade" id="sharedByMe">
        @if($sharedByMe->count() > 0)
            @foreach($sharedByMe as $perm)
            <div class="file-item">
                <div class="file-icon"><i class="fas {{ $perm->file?->icon ?? 'fa-file' }}"></i></div>
                <div class="file-info">
                    <div class="file-name">{{ $perm->file?->original_name ?? 'Unknown file' }}</div>
                    <div class="file-meta">
                        Shared with {{ $perm->user?->email ?? 'Unknown' }} &middot;
                        {{ $perm->permission_level }} access &middot;
                        {{ $perm->created_at->diffForHumans() }}
                        @if($perm->expires_at)
                        &middot; Expires {{ $perm->expires_at->diffForHumans() }}
                        @endif
                    </div>
                </div>
                <span class="badge-department" style="background:#d1fae5;color:#059669;">
                    {{ ucfirst($perm->permission_level) }}
                </span>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fas fa-share-alt"></i>
                <h4>No items shared by you</h4>
                <p>Share files with colleagues using the share button</p>
            </div>
        @endif
    </div>

    <div class="tab-pane fade" id="external">
        @if($externalShares->count() > 0)
            @foreach($externalShares as $share)
            <div class="file-item">
                <div class="file-icon"><i class="fas fa-external-link-alt" style="color:#7c3aed;"></i></div>
                <div class="file-info">
                    <div class="file-name">{{ $share->file?->original_name ?? 'Unknown' }}</div>
                    <div class="file-meta">
                        Shared with {{ $share->email }} &middot;
                        {{ $share->permission_level }} access &middot;
                        @if($share->expires_at)
                        Expires {{ $share->expires_at->diffForHumans() }}
                        @else
                        No expiration
                        @endif
                    </div>
                </div>
                <span class="badge-department" style="background:#fef3c7;color:#d97706;">
                    External
                </span>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fas fa-external-link-alt"></i>
                <h4>No external shares</h4>
                <p>External shares will appear here when you share with people outside BOWDI</p>
            </div>
        @endif
    </div>
</div>
@endsection
