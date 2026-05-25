@extends('layouts.app')

@section('title', 'Starred Files')

@section('content')
<div class="page-header">
    <div>
        <h2>Starred Files</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Your starred and favorites files</p>
    </div>
</div>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
    @if($files->count() > 0)
        @foreach($files as $file)
        <div class="file-item" data-id="{{ $file->id }}" onclick="window.location='{{ route('files.show', $file) }}'">
            <div class="file-icon"><i class="fas {{ $file->icon }}"></i></div>
            <div class="file-info">
                <div class="file-name">{{ $file->original_name }}</div>
                <div class="file-meta">{{ $file->size_for_humans }} &middot; {{ $file->department?->name }} &middot; {{ $file->created_at->diffForHumans() }}</div>
            </div>
            <i class="fas fa-star" style="color:#d97706;cursor:pointer;" onclick="event.stopPropagation();toggleStar({{ $file->id }})"></i>
        </div>
        @endforeach

        <div style="margin-top:16px;">{{ $files->links() }}</div>
    @else
        <div class="empty-state">
            <i class="far fa-star"></i>
            <h4>No starred files</h4>
            <p>Star important files to find them quickly here</p>
        </div>
    @endif
</div>
@endsection
