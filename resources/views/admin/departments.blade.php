@extends('layouts.app')

@section('title', 'Manage Departments')

@section('content')
<div class="page-header">
    <div>
        <h2>Department Management</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Create and manage department workspaces</p>
    </div>
    <button class="btn-primary" onclick="new bootstrap.Modal(document.getElementById('createDeptModal')).show()">
        <i class="fas fa-plus"></i> New Department
    </button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));gap:16px;">
    @foreach($departments as $dept)
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:40px;height:40px;border-radius:10px;background:{{ $dept->color }}20;display:flex;align-items:center;justify-content:center;color:{{ $dept->color }};">
                    <i class="fas fa-{{ $dept->icon ?? 'folder' }}"></i>
                </div>
                <div>
                    <h6 style="font-weight:600;margin:0;">{{ $dept->name }}</h6>
                    <span style="font-size:12px;color:#94a3b8;">{{ $dept->users_count }} members</span>
                </div>
            </div>
            <div>
                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $dept->is_active ? '#059669' : '#dc2626' }};"></span>
            </div>
        </div>

        <div style="display:flex;gap:16px;font-size:13px;color:#64748b;margin-bottom:16px;">
            <span>{{ $dept->folders_count }} folders</span>
            <span>{{ $dept->files_count }} files</span>
        </div>

        @if($dept->google_drive_folder_id)
        <div style="font-size:12px;color:#94a3b8;margin-bottom:12px;">
            <i class="fab fa-google-drive"></i> Drive folder synced
        </div>
        @endif

        <div style="display:flex;gap:8px;">
            <button class="btn-secondary" style="padding:6px 12px;font-size:12px;" onclick="editDept({{ $dept->id }})">
                <i class="fas fa-edit"></i> Edit
            </button>
            <a href="{{ route('departments.show', $dept) }}" class="btn-secondary" style="padding:6px 12px;font-size:12px;text-decoration:none;">
                <i class="fas fa-external-link-alt"></i> Open
            </a>
        </div>
    </div>
    @endforeach
</div>

<div class="modal fade" id="createDeptModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header" style="border:none;padding:20px 24px 0;">
                <h5 class="modal-title" style="font-weight:600;">Create Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.departments.create') }}">
                @csrf
                <div class="modal-body" style="padding:16px 24px;">
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Department Name</label>
                        <input type="text" name="name" class="form-control" style="border-radius:8px;" required>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Description</label>
                        <textarea name="description" class="form-control" style="border-radius:8px;" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Color</label>
                        <input type="color" name="color" class="form-control form-control-color" style="border-radius:8px;width:60px;">
                    </div>
                    <div class="mb-3">
                        <label style="font-size:13px;font-weight:500;">Google Group Email</label>
                        <input type="email" name="google_group_email" class="form-control" style="border-radius:8px;" placeholder="dept@bowdi.org">
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:0 24px 20px;">
                    <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-primary">Create Department</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
