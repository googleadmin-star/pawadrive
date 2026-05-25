@extends('layouts.app')

@section('title', $department->name)

@section('content')
<div class="page-header">
    <div>
        <nav class="breadcrumb-custom" style="margin-bottom:8px;">
            <a href="{{ route('departments.index') }}">Departments</a>
            <span class="separator">/</span>
            @if($currentFolder)
                @foreach($currentFolder->ancestors as $ancestor)
                <a href="{{ route('departments.show', ['department' => $department, 'folder' => $ancestor->id]) }}">{{ $ancestor->name }}</a>
                <span class="separator">/</span>
                @endforeach
                <span class="current">{{ $currentFolder->name }}</span>
            @else
                <span class="current">{{ $department->name }}</span>
            @endif
        </nav>
        <h2>{{ $currentFolder->name ?? $department->name }}</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">
            {{ $department->folders_count ?? 0 }} folders &middot;
            {{ $department->files_count ?? 0 }} files
        </p>
    </div>
    <div style="display:flex;gap:8px;">
        @if(in_array($userPermission, ['edit', 'admin']))
        <button class="btn-primary" onclick="showCreateFolderModal()">
            <i class="fas fa-folder-plus"></i> New Folder
        </button>
        <button class="btn-secondary" onclick="document.getElementById('fileInput').click()">
            <i class="fas fa-upload"></i> Upload
        </button>
        <input type="file" id="fileInput" multiple style="display:none" onchange="uploadFiles(this, {{ $department->id }}, {{ $currentFolder?->id ?? 'null' }})">
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:24px;">
    <div>
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;">
            <h6 style="font-size:13px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Folders</h6>
            <ul class="folder-tree" id="folderTree">
                @foreach($folderTree as $node)
                    @include('partials.folder-tree-node', ['node' => $node, 'department' => $department, 'currentFolderId' => $currentFolder?->id])
                @endforeach
            </ul>

            @if(count($folderTree) === 0)
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">No folders yet</p>
            @endif
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;margin-top:16px;">
            <h6 style="font-size:13px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Team Members</h6>
            @foreach($teamMembers as $member)
            <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9;">
                <img src="{{ $member->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($member->name).'&background=2563eb&color=fff&size=32' }}"
                     style="width:32px;height:32px;border-radius:50%;" alt="">
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $member->name }}</div>
                    <div style="font-size:11px;color:#94a3b8;">{{ ucfirst(str_replace('_', ' ', $member->pivot->role)) }}</div>
                </div>
            </div>
            @endforeach

            @if($teamMembers->count() === 0)
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:12px 0;">No team members</p>
            @endif
        </div>
    </div>

    <div>
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                <div style="display:flex;gap:4px;flex:1;">
                    <button class="btn-secondary" style="padding:6px 12px;font-size:13px;" onclick="toggleView('grid')">
                        <i class="fas fa-th"></i> Grid
                    </button>
                    <button class="btn-secondary" style="padding:6px 12px;font-size:13px;" onclick="toggleView('list')">
                        <i class="fas fa-list"></i> List
                    </button>
                </div>
                <select style="padding:6px 12px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;background:#fff;" onchange="changeSort(this.value)">
                    <option value="name">Name</option>
                    <option value="created_at">Date Created</option>
                    <option value="updated_at">Last Modified</option>
                    <option value="size">Size</option>
                </select>
            </div>

            <div id="viewContainer">
                @if($folders->count() > 0 || $files->count() > 0)
                    <div class="file-grid" id="itemsGrid">
                        @foreach($folders as $folder)
                        <div class="file-card folder-item" data-id="{{ $folder->id }}" data-type="folder" onclick="window.location='{{ route('departments.show', ['department' => $department, 'folder' => $folder->id]) }}'">
                            <div class="file-thumb" style="background:{{ $folder->color ?? '#fef3c7' }}20;color:{{ $folder->color ?? '#d97706' }};">
                                <i class="fas fa-folder"></i>
                            </div>
                            <div class="file-card-name">{{ $folder->name }}</div>
                            <div class="file-card-meta">{{ $folder->children_count ?? 0 }} folders &middot; {{ $folder->files_count ?? 0 }} files</div>
                        </div>
                        @endforeach

                        @foreach($files as $file)
                        <div class="file-card file-item" data-id="{{ $file->id }}" data-type="file" onclick="window.location='{{ route('files.show', $file) }}'">
                            <div class="file-thumb">
                                <i class="fas {{ $file->icon }}" style="color:#2563eb;"></i>
                            </div>
                            <div class="file-card-name">{{ $file->original_name }}</div>
                            <div class="file-card-meta">{{ $file->size_for_humans }} &middot; {{ $file->created_at->format('M d, Y') }}</div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <h4>This folder is empty</h4>
                        <p>Upload files or create folders to get started</p>
                        @if(in_array($userPermission, ['edit', 'admin']))
                        <div style="margin-top:16px;display:flex;gap:8px;justify-content:center;">
                            <button class="btn-primary" onclick="showCreateFolderModal()">
                                <i class="fas fa-folder-plus"></i> New Folder
                            </button>
                            <button class="btn-secondary" onclick="document.getElementById('fileInput').click()">
                                <i class="fas fa-upload"></i> Upload Files
                            </button>
                        </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-top:20px;">
            <h5 style="font-size:14px;font-weight:600;margin-bottom:12px;">Recent Activity</h5>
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
                <p style="color:#94a3b8;font-size:13px;text-align:center;">No recent activity in this department</p>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="createFolderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;padding:8px;">
            <div class="modal-header" style="border:none;padding:16px 20px 0;">
                <h5 class="modal-title" style="font-weight:600;">Create New Folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createFolderForm" method="POST" action="{{ route('departments.folders.create', $department) }}">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $currentFolder?->id }}">
                <div class="modal-body" style="padding:16px 20px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">Folder Name</label>
                        <input type="text" name="name" class="form-control" style="padding:10px 14px;border-radius:8px;" placeholder="Enter folder name" required>
                    </div>
                    <div style="margin-top:12px;">
                        <label style="display:block;font-size:13px;font-weight:500;margin-bottom:6px;">Description (optional)</label>
                        <textarea name="description" class="form-control" style="padding:10px 14px;border-radius:8px;" rows="2" placeholder="Brief description"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border:none;padding:0 20px 16px;">
                    <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-primary">Create Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px;border:none;padding:8px;">
            <div class="modal-header" style="border:none;padding:16px 20px 0;">
                <h5 class="modal-title" style="font-weight:600;">Upload Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:16px 20px;">
                <form id="uploadForm" method="POST" action="{{ route('files.upload') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="department_id" value="{{ $department->id }}">
                    <input type="hidden" name="folder_id" value="{{ $currentFolder?->id }}">
                    <div class="drop-zone" id="dropZone">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p><strong>Drag & drop files here</strong></p>
                        <p style="font-size:12px;">or click to browse (Max 100MB per file)</p>
                        <input type="file" name="files[]" multiple style="display:none;" id="modalFileInput">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border:none;padding:0 20px 16px;">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-primary" onclick="document.getElementById('modalFileInput').click()">Browse Files</button>
            </div>
        </div>
    </div>
</div>

<style>
.drop-zone.dragover { border-color: #2563eb; background: #f0f7ff; }
</style>
@endsection

@push('scripts')
<script>
function showCreateFolderModal() {
    new bootstrap.Modal(document.getElementById('createFolderModal')).show();
}

function toggleView(view) {
    const container = document.getElementById('itemsGrid');
    if (container) {
        container.style.display = 'none';
    }
    localStorage.setItem('deptView', view);
}

function changeSort(value) {
    const url = new URL(window.location);
    url.searchParams.set('sort', value);
    window.location = url.toString();
}

document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    if (dropZone) {
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        dropZone.addEventListener('dragleave', function() {
            this.classList.remove('dragover');
        });
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            const input = document.getElementById('modalFileInput');
            input.files = e.dataTransfer.files;
            if (input.files.length > 0) {
                document.getElementById('uploadForm').submit();
            }
        });
        dropZone.addEventListener('click', function() {
            document.getElementById('modalFileInput').click();
        });
        document.getElementById('modalFileInput').addEventListener('change', function() {
            if (this.files.length > 0) {
                document.getElementById('uploadForm').submit();
            }
        });
    }
});
</script>
@endpush
