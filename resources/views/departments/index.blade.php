@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="page-header">
    <div>
        <h2>Departments</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Browse and manage department workspaces</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:20px;">
    @foreach($departments as $dept)
    <a href="{{ route('departments.show', $dept) }}" class="dep-card">
        <div class="dep-icon" style="background:{{ $dept->color }}20;color:{{ $dept->color }};">
            <i class="fas fa-{{ $dept->icon ?? 'folder' }}"></i>
        </div>
        <h5>{{ $dept->name }}</h5>
        <p>{{ $dept->description ?? 'Department workspace' }}</p>
        <div class="dep-stats">
            <span><i class="fas fa-folder me-1"></i> {{ $dept->folders_count ?? 0 }} folders</span>
            <span><i class="fas fa-file me-1"></i> {{ $dept->files_count ?? 0 }} files</span>
            <span><i class="fas fa-users me-1"></i> {{ $dept->users_count ?? 0 }} members</span>
        </div>
    </a>
    @endforeach
</div>
@endsection
