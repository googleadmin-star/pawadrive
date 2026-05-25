@extends('layouts.app')

@section('title', 'Shared File Access')

@section('content')
<div style="max-width:600px;margin:40px auto;text-align:center;">
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:40px;box-shadow:0 4px 24px rgba(0,0,0,0.06);">
        <div style="font-size:48px;color:#2563eb;margin-bottom:16px;">
            <i class="fas {{ $file->icon }}"></i>
        </div>
        <h3 style="font-weight:600;margin-bottom:8px;">{{ $file->original_name }}</h3>
        <p style="color:#64748b;margin-bottom:24px;">
            {{ $file->size_for_humans }} &middot; {{ strtoupper($file->extension) }}
        </p>
        <p style="color:#64748b;font-size:14px;margin-bottom:24px;">
            You have <strong>{{ ucfirst($collaborator->permission_level) }}</strong> access to this file.
        </p>

        <div style="display:flex;gap:12px;justify-content:center;">
            @if(in_array($collaborator->permission_level, ['view', 'comment', 'edit', 'admin']))
            <a href="{{ $file->google_drive_view_link ?? '#' }}" class="btn-primary" target="_blank">
                <i class="fas fa-eye"></i> View File
            </a>
            @endif
            <a href="{{ $file->google_drive_download_link ?? '#' }}" class="btn-secondary">
                <i class="fas fa-download"></i> Download
            </a>
        </div>
    </div>
</div>
@endsection
