@extends('layouts.app')

@section('title', $file->original_name)

@section('content')
<div class="page-header">
    <div>
        <nav class="breadcrumb-custom" style="margin-bottom:8px;">
            <a href="{{ route('departments.show', $file->department) }}">{{ $file->department->name }}</a>
            @if($file->folder)
            <span class="separator">/</span>
            @foreach($file->folder->ancestors as $ancestor)
            <a href="{{ route('departments.show', ['department' => $file->department, 'folder' => $ancestor->id]) }}">{{ $ancestor->name }}</a>
            <span class="separator">/</span>
            @endforeach
            <a href="{{ route('departments.show', ['department' => $file->department, 'folder' => $file->folder->id]) }}">{{ $file->folder->name }}</a>
            @endif
            <span class="separator">/</span>
            <span class="current">{{ $file->original_name }}</span>
        </nav>
        <h2>{{ $file->original_name }}</h2>
    </div>
    <div style="display:flex;gap:8px;">
        <button class="btn-secondary" onclick="toggleStar({{ $file->id }})">
            <i class="{{ $file->is_starred ? 'fas' : 'far' }} fa-star"></i> Star
        </button>
        <a href="{{ route('files.download', $file) }}" class="btn-primary">
            <i class="fas fa-download"></i> Download
        </a>
        <a href="{{ route('files.preview', $file) }}" class="btn-secondary" target="_blank">
            <i class="fas fa-external-link-alt"></i> Open in Drive
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;">
    <div>
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:40px;display:flex;align-items:center;justify-content:center;min-height:300px;">
            @if(in_array($file->extension, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']))
                <img src="{{ $file->google_drive_view_link ?? $file->google_drive_file_url }}" alt="{{ $file->original_name }}" style="max-width:100%;max-height:400px;border-radius:8px;">
            @else
                <div style="text-align:center;">
                    <i class="fas {{ $file->icon }}" style="font-size:64px;color:#2563eb;margin-bottom:16px;"></i>
                    <h5 style="font-weight:600;">{{ $file->original_name }}</h5>
                    <p style="color:#64748b;">{{ $file->size_for_humans }} &middot; {{ strtoupper($file->extension) }} file</p>
                    <a href="{{ route('files.preview', $file) }}" class="btn-primary" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Open in Google Drive
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div>
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-bottom:16px;">
            <h6 style="font-size:14px;font-weight:600;margin-bottom:12px;">File Details</h6>
            <div style="font-size:13px;">
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;">Type</span>
                    <span>{{ strtoupper($file->extension) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;">Size</span>
                    <span>{{ $file->size_for_humans }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;">MIME Type</span>
                    <span style="font-size:11px;">{{ $file->mime_type }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;">Uploaded by</span>
                    <span>{{ $file->uploader?->name ?? 'Unknown' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;">Uploaded</span>
                    <span>{{ $file->created_at->format('M d, Y g:i A') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                    <span style="color:#64748b;">Last viewed</span>
                    <span>{{ $file->last_viewed_at ? $file->last_viewed_at->diffForHumans() : 'Never' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;">
                    <span style="color:#64748b;">Downloads</span>
                    <span>{{ $file->download_count }}</span>
                </div>
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
            <h6 style="font-size:14px;font-weight:600;margin-bottom:12px;">Share</h6>
            <form method="POST" action="{{ route('files.share', $file) }}">
                @csrf
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <input type="email" name="email" class="form-control" style="border-radius:8px;font-size:13px;" placeholder="user@bowdi.org" required>
                </div>
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <select name="permission_level" class="form-select" style="border-radius:8px;font-size:13px;">
                        <option value="view">View</option>
                        <option value="comment">Comment</option>
                        <option value="edit">Edit</option>
                    </select>
                    <input type="number" name="expires_in_days" class="form-control" style="border-radius:8px;font-size:13px;width:100px;" placeholder="Days" min="1" max="365">
                </div>
                <button type="submit" class="btn-primary" style="width:100%;justify-content:center;font-size:13px;">
                    <i class="fas fa-share"></i> Share
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
