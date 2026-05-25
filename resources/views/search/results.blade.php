@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="page-header">
    <div>
        <h2>Search Results</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Showing results for "{{ $query }}"</p>
    </div>
</div>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-bottom:20px;">
    <h5 style="font-size:14px;font-weight:600;margin-bottom:12px;">Folders ({{ $folders->count() }})</h5>
    @if($folders->count() > 0)
        @foreach($folders as $folder)
        <div class="folder-item" onclick="window.location='{{ route('departments.show', ['department' => $folder->department, 'folder' => $folder->id]) }}'">
            <div class="folder-icon"><i class="fas fa-folder"></i></div>
            <div class="folder-info">
                <div class="folder-name">{{ $folder->name }}</div>
                <div class="folder-meta">{{ $folder->department?->name }} &middot; {{ $folder->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @endforeach
    @else
        <p style="color:#94a3b8;font-size:13px;">No folders found</p>
    @endif
</div>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
    <h5 style="font-size:14px;font-weight:600;margin-bottom:12px;">Files ({{ $files->count() }})</h5>
    @if($files->count() > 0)
        @foreach($files as $file)
        <div class="file-item" data-id="{{ $file->id }}" onclick="window.location='{{ route('files.show', $file) }}'">
            <div class="file-icon"><i class="fas {{ $file->icon }}"></i></div>
            <div class="file-info">
                <div class="file-name">{{ $file->original_name }}</div>
                <div class="file-meta">{{ $file->size_for_humans }} &middot; {{ $file->department?->name }} &middot; {{ $file->uploader?->name }} &middot; {{ $file->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @endforeach
    @else
        <p style="color:#94a3b8;font-size:13px;">No files found</p>
    @endif
</div>

@if($folders->count() === 0 && $files->count() === 0)
<div style="text-align:center;padding:60px 20px;">
    <i class="fas fa-search" style="font-size:48px;color:#94a3b8;margin-bottom:16px;"></i>
    <h4 style="color:#475569;">No results found</h4>
    <p style="color:#94a3b8;">Try different keywords or browse departments</p>
</div>
@endif
@endsection
