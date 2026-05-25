<li>
    <div class="tree-item {{ isset($currentFolderId) && $currentFolderId == $node['id'] ? 'active' : '' }}"
         onclick="window.location='{{ route('departments.show', ['department' => $department, 'folder' => $node['id']]) }}'">
        @if(count($node['children']) > 0)
        <i class="fas fa-chevron-right tree-toggle" style="font-size:10px;"></i>
        @else
        <span style="width:20px;display:inline-block;"></span>
        @endif
        <i class="fas fa-folder" style="color:{{ $node['color'] ?? '#d97706' }};font-size:13px;"></i>
        <span>{{ $node['name'] }}</span>
        @if($node['children_count'] > 0 || $node['files_count'] > 0)
        <span style="margin-left:auto;font-size:11px;color:#94a3b8;">{{ $node['children_count'] }}/{{ $node['files_count'] }}</span>
        @endif
    </div>
    @if(count($node['children']) > 0)
    <ul style="display:none;">
        @foreach($node['children'] as $child)
            @include('partials.folder-tree-node', ['node' => $child, 'department' => $department, 'currentFolderId' => $currentFolderId ?? null])
        @endforeach
    </ul>
    @endif
</li>
