<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - PawaDrive</title>

    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #dbeafe;
            --sidebar-width: 260px;
            --header-height: 64px;
        }

        * { font-family: 'Inter', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #f8fafc;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .dark body, body.dark {
            background: #0f172a;
            color: #e2e8f0;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #e5e7eb;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .dark .sidebar {
            background: #1e293b;
            border-color: #334155;
        }

        .sidebar-brand {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dark .sidebar-brand { border-color: #334155; }

        .sidebar-brand img { width: 36px; height: 36px; border-radius: 8px; }
        .sidebar-brand h1 { font-size: 18px; font-weight: 700; color: var(--primary); margin: 0; }

        .sidebar-nav { padding: 12px 0; }
        .sidebar-nav .nav-item { padding: 0 12px; margin: 2px 0; }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .dark .sidebar-nav .nav-link { color: #94a3b8; }

        .sidebar-nav .nav-link:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .dark .sidebar-nav .nav-link:hover {
            background: #334155;
            color: #f1f5f9;
        }

        .sidebar-nav .nav-link.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .dark .sidebar-nav .nav-link.active {
            background: #1e3a5f;
            color: #60a5fa;
        }

        .sidebar-nav .nav-link i { width: 20px; text-align: center; font-size: 16px; }

        .sidebar-nav .nav-section {
            padding: 16px 24px 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .header {
            height: var(--header-height);
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .dark .header {
            background: #1e293b;
            border-color: #334155;
        }

        .header-search {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            max-width: 480px;
        }

        .header-search input {
            width: 100%;
            padding: 8px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            background: #f8fafc;
            transition: all 0.2s;
        }

        .dark .header-search input {
            background: #334155;
            border-color: #475569;
            color: #f1f5f9;
        }

        .header-search input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-actions .btn-icon {
            width: 36px;
            height: 36px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            background: #fff;
            cursor: pointer;
            transition: all 0.2s;
        }

        .dark .header-actions .btn-icon {
            background: #334155;
            border-color: #475569;
            color: #94a3b8;
        }

        .header-actions .btn-icon:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .header-actions .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.2s;
        }

        .header-actions .user-avatar:hover { border-color: var(--primary); }

        .page-content { padding: 24px 32px; }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            transition: all 0.2s;
        }

        .dark .stat-card {
            background: #1e293b;
            border-color: #334155;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transform: translateY(-1px);
        }

        .stat-card .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-card .stat-value { font-size: 24px; font-weight: 700; line-height: 1.2; }
        .stat-card .stat-label { font-size: 13px; color: #64748b; margin-top: 4px; }

        .dark .stat-card .stat-label { color: #94a3b8; }

        .file-item, .folder-item {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .dark .file-item, .dark .folder-item {
            background: #1e293b;
            border-color: #334155;
        }

        .file-item:hover, .folder-item:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .dark .file-item:hover, .dark .folder-item:hover {
            background: #334155;
            border-color: #475569;
        }

        .file-icon, .folder-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .folder-icon { background: #fef3c7; color: #d97706; }
        .file-icon { background: #dbeafe; color: #2563eb; }

        .dark .folder-icon { background: #78350f; color: #fbbf24; }
        .dark .file-icon { background: #1e3a5f; color: #60a5fa; }

        .file-info, .folder-info { flex: 1; min-width: 0; }
        .file-name, .folder-name { font-size: 14px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .file-meta, .folder-meta { font-size: 12px; color: #94a3b8; margin-top: 2px; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header h2 { font-size: 22px; font-weight: 700; margin: 0; }
        .dark .page-header h2 { color: #f1f5f9; }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .breadcrumb-custom a {
            color: #64748b;
            text-decoration: none;
        }

        .breadcrumb-custom a:hover { color: var(--primary); }
        .breadcrumb-custom .separator { color: #cbd5e1; }
        .breadcrumb-custom .current { color: #1e293b; font-weight: 500; }

        .dark .breadcrumb-custom .current { color: #f1f5f9; }

        .btn-primary {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover { background: var(--primary-dark); }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e5e7eb;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .dark .btn-secondary {
            background: #334155;
            color: #e2e8f0;
            border-color: #475569;
        }

        .btn-secondary:hover { background: #e2e8f0; }
        .dark .btn-secondary:hover { background: #475569; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i { font-size: 48px; margin-bottom: 16px; }
        .empty-state h4 { font-size: 18px; color: #475569; margin-bottom: 8px; }
        .dark .empty-state h4 { color: #94a3b8; }

        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease;
        }

        .toast-success { background: #059669; color: #fff; }
        .toast-error { background: #dc2626; color: #fff; }

        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        .dropdown-menu-custom {
            position: absolute;
            right: 0;
            top: 100%;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            min-width: 200px;
            padding: 4px;
            z-index: 1000;
            display: none;
        }

        .dark .dropdown-menu-custom {
            background: #1e293b;
            border-color: #334155;
        }

        .dropdown-menu-custom.show { display: block; }

        .dropdown-menu-custom a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 6px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.1s;
        }

        .dark .dropdown-menu-custom a { color: #cbd5e1; }

        .dropdown-menu-custom a:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .dark .dropdown-menu-custom a:hover {
            background: #334155;
            color: #f1f5f9;
        }

        .dropdown-menu-custom .dropdown-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 4px 0;
        }

        .dark .dropdown-menu-custom .dropdown-divider { background: #334155; }

        .badge-department {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .file-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }

        .file-grid .file-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .dark .file-grid .file-card {
            background: #1e293b;
            border-color: #334155;
        }

        .file-grid .file-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }

        .file-card .file-thumb {
            width: 100%;
            height: 120px;
            border-radius: 6px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 12px;
        }

        .dark .file-card .file-thumb { background: #334155; }

        .file-card .file-card-name { font-size: 14px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .file-card .file-card-meta { font-size: 12px; color: #94a3b8; margin-top: 4px; }

        .theme-toggle { cursor: pointer; }

        .activity-timeline {
            position: relative;
            padding-left: 24px;
        }

        .activity-timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e5e7eb;
        }

        .dark .activity-timeline::before { background: #334155; }

        .activity-item {
            position: relative;
            margin-bottom: 16px;
        }

        .activity-item::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid #fff;
        }

        .dark .activity-item::before { border-color: #1e293b; }

        .activity-item .activity-text { font-size: 13px; }
        .activity-item .activity-time { font-size: 11px; color: #94a3b8; margin-top: 2px; }

        .drop-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .dark .drop-zone { border-color: #475569; }

        .drop-zone:hover, .drop-zone.dragover {
            border-color: var(--primary);
            background: #f0f7ff;
        }

        .dark .drop-zone:hover, .dark .drop-zone.dragover {
            background: #1e3a5f;
            border-color: #60a5fa;
        }

        .drop-zone i { font-size: 36px; color: #94a3b8; margin-bottom: 12px; }
        .drop-zone p { color: #64748b; font-size: 14px; }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #e5e7eb;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .folder-tree {
            list-style: none;
            padding-left: 0;
        }

        .folder-tree li {
            padding: 4px 0;
        }

        .folder-tree .tree-toggle {
            cursor: pointer;
            width: 20px;
            display: inline-block;
            color: #94a3b8;
        }

        .folder-tree .tree-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            color: #475569;
            text-decoration: none;
            transition: all 0.1s;
        }

        .dark .folder-tree .tree-item { color: #cbd5e1; }

        .folder-tree .tree-item:hover {
            background: #f1f5f9;
        }

        .dark .folder-tree .tree-item:hover { background: #334155; }

        .folder-tree .tree-item.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .dark .folder-tree .tree-item.active { background: #1e3a5f; color: #60a5fa; }

        .folder-tree ul {
            list-style: none;
            padding-left: 24px;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .dep-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .dark .dep-card {
            background: #1e293b;
            border-color: #334155;
        }

        .dep-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }

        .dark .dep-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.2); }

        .dep-card .dep-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .dep-card h5 { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
        .dep-card p { font-size: 13px; color: #64748b; margin: 0; }
        .dark .dep-card p { color: #94a3b8; }
        .dep-card .dep-stats { display: flex; gap: 16px; margin-top: 12px; font-size: 12px; color: #94a3b8; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .page-content { padding: 16px; }
            .header { padding: 0 16px; }
            .file-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
        }

        .context-menu {
            position: fixed;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            min-width: 180px;
            padding: 4px;
            z-index: 10000;
            display: none;
        }

        .dark .context-menu { background: #1e293b; border-color: #334155; }
        .context-menu.show { display: block; }
        .context-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.1s;
        }
        .dark .context-menu a { color: #cbd5e1; }
        .context-menu a:hover { background: #f1f5f9; }
        .dark .context-menu a:hover { background: #334155; }
        .context-menu a.danger { color: #dc2626; }
    </style>

    @stack('styles')
</head>
<body>
    <div class="toast-container" id="toastContainer"></div>

    @auth
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div style="width:36px;height:36px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:18px;">P</div>
            <div>
                <h1>PawaDrive</h1>
                <div style="font-size:10px;color:#94a3b8;font-weight:500;">BOWDI Enterprise</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i> Departments
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('shared.index') }}" class="nav-link {{ request()->routeIs('shared.*') ? 'active' : '' }}">
                    <i class="fas fa-share-alt"></i> Shared
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('files.starred') }}" class="nav-link {{ request()->routeIs('files.starred') ? 'active' : '' }}">
                    <i class="fas fa-star"></i> Starred
                </a>
            </div>

            @if(auth()->user()->isSuperAdmin())
            <div class="nav-section">Administration</div>

            <div class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Admin Panel
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('admin.users') }}" class="nav-link">
                    <i class="fas fa-users-cog"></i> Users
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('admin.audit-logs') }}" class="nav-link">
                    <i class="fas fa-clipboard-list"></i> Audit Logs
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('admin.settings') }}" class="nav-link">
                    <i class="fas fa-sliders-h"></i> Settings
                </a>
            </div>
            @endif
        </nav>
    </aside>

    <div class="main-content">
        <header class="header">
            <div class="header-search">
                <button class="btn-icon d-md-none" onclick="document.getElementById('sidebar').classList.toggle('open')" style="border:none;background:transparent;cursor:pointer;">
                    <i class="fas fa-bars"></i>
                </button>
                <form action="{{ route('search') }}" method="GET" style="width:100%;">
                    <input type="text" name="q" placeholder="Search files, folders, departments..." value="{{ request('q') }}">
                </form>
            </div>

            <div class="header-actions">
                <button class="btn-icon theme-toggle" onclick="toggleTheme()" title="Toggle theme">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>

                <a href="{{ route('notifications.index') }}" class="btn-icon" style="position:relative;text-decoration:none;">
                    <i class="fas fa-bell"></i>
                    <span id="notifBadge" class="badge bg-danger" style="position:absolute;top:-4px;right:-4px;font-size:9px;min-width:16px;height:16px;display:none;align-items:center;justify-content:center;border-radius:50%;">0</span>
                </a>

                <div style="position:relative;">
                    <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=2563eb&color=fff' }}"
                         alt="Avatar"
                         class="user-avatar"
                         onclick="toggleDropdown('userMenu')">
                    <div class="dropdown-menu-custom" id="userMenu">
                        <div style="padding:12px 12px 8px;">
                            <div style="font-weight:600;font-size:14px;">{{ auth()->user()->name }}</div>
                            <div style="font-size:12px;color:#94a3b8;">{{ auth()->user()->email }}</div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a>
                        <a href="{{ route('admin.settings') }}"><i class="fas fa-user-cog"></i> Profile Settings</a>
                        <div class="dropdown-divider"></div>
                        <a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Sign Out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-content">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:8px;font-size:14px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:8px;font-size:14px;">
                <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <div class="context-menu" id="contextMenu">
        <a href="#" data-action="preview"><i class="fas fa-eye"></i> Preview</a>
        <a href="#" data-action="download"><i class="fas fa-download"></i> Download</a>
        <a href="#" data-action="share"><i class="fas fa-share"></i> Share</a>
        <div class="dropdown-divider"></div>
        <a href="#" data-action="rename"><i class="fas fa-pen"></i> Rename</a>
        <a href="#" data-action="move"><i class="fas fa-folder-open"></i> Move</a>
        <div class="dropdown-divider"></div>
        <a href="#" data-action="delete" class="danger"><i class="fas fa-trash"></i> Delete</a>
    </div>
    @endauth

    @guest
        @yield('content')
    @endguest

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        function toggleDropdown(id) {
            document.getElementById(id)?.classList.toggle('show');
        }

        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('themeIcon');
            const isDark = html.getAttribute('data-theme') === 'dark';
            html.setAttribute('data-theme', isDark ? 'light' : 'dark');
            document.body.classList.toggle('dark', !isDark);
            icon.className = isDark ? 'fas fa-moon' : 'fas fa-sun';
            localStorage.setItem('theme', isDark ? 'light' : 'dark');
        }

        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.body.classList.add('dark');
            document.getElementById('themeIcon').className = 'fas fa-sun';
        }

        document.addEventListener('click', function(e) {
            document.querySelectorAll('.dropdown-menu-custom').forEach(m => {
                if (!m.parentElement.contains(e.target)) m.classList.remove('show');
            });
            document.getElementById('contextMenu')?.classList.remove('show');
        });

        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.textContent = message;
            container.appendChild(toast);
            setTimeout(() => { toast.remove(); }, 4000);
        }

        @if(session('success'))
            showToast('{{ session('success') }}', 'success');
        @endif

        @if($errors->any())
            showToast('{{ $errors->first() }}', 'error');
        @endif

        function getUnreadCount() {
            $.get('{{ route('notifications.unread-count') }}', function(data) {
                const badge = document.getElementById('notifBadge');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            });
        }

        @auth
            getUnreadCount();
            setInterval(getUnreadCount, 30000);
        @endauth

        document.addEventListener('contextmenu', function(e) {
            const item = e.target.closest('.file-item, .folder-item, .file-card');
            if (item) {
                e.preventDefault();
                const menu = document.getElementById('contextMenu');
                const type = item.classList.contains('folder-item') ? 'folder' : 'file';
                const id = item.dataset.id;
                menu.dataset.type = type;
                menu.dataset.id = id;
                menu.style.left = e.pageX + 'px';
                menu.style.top = e.pageY + 'px';
                menu.classList.add('show');
            }
        });

        function uploadFiles(input, departmentId, folderId) {
            const formData = new FormData();
            formData.append('department_id', departmentId);
            if (folderId) formData.append('folder_id', folderId);

            for (const file of input.files) {
                formData.append('files[]', file);
            }

            $.ajax({
                url: '{{ route('files.upload') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    showToast(response.files.length + ' file(s) uploaded successfully');
                    location.reload();
                },
                error: function(xhr) {
                    showToast('Upload failed: ' + (xhr.responseJSON?.message || 'Unknown error'), 'error');
                }
            });
        }

        function createFolder(departmentId, parentId, name) {
            $.post('{{ route('departments.folders.create', ['department' => '__dept__']) }}'.replace('__dept__', departmentId), {
                name: name,
                parent_id: parentId
            }).done(function() {
                showToast('Folder created successfully');
                location.reload();
            }).fail(function(xhr) {
                showToast('Failed to create folder: ' + (xhr.responseJSON?.message || 'Error'), 'error');
            });
        }

        function renameFolder(folderId, name) {
            $.ajax({
                url: '{{ route('folders.rename', ['folder' => '__fid__']) }}'.replace('__fid__', folderId),
                method: 'PUT',
                data: { name: name }
            }).done(function() {
                showToast('Folder renamed');
                location.reload();
            }).fail(function(xhr) {
                showToast('Failed to rename: ' + (xhr.responseJSON?.message || 'Error'), 'error');
            });
        }

        function archiveFolder(folderId) {
            $.post('{{ route('folders.archive', ['folder' => '__fid__']) }}'.replace('__fid__', folderId))
                .done(function() {
                    showToast('Folder archived');
                    location.reload();
                });
        }

        function deleteFile(fileId) {
            if (!confirm('Are you sure you want to delete this file?')) return;
            $.ajax({
                url: '{{ route('files.delete', ['file' => '__fid__']) }}'.replace('__fid__', fileId),
                method: 'DELETE'
            }).done(function() {
                showToast('File deleted');
                location.reload();
            });
        }

        function toggleStar(fileId) {
            $.post('{{ route('files.star', ['file' => '__fid__']) }}'.replace('__fid__', fileId))
                .done(function(r) {
                    const icon = $(`[data-file-id="${fileId}"] .star-icon`);
                    icon.toggleClass('fas far');
                });
        }

        $('.drop-zone').on('dragover', function(e) {
            e.preventDefault();
            $(this).addClass('dragover');
        }).on('dragleave', function() {
            $(this).removeClass('dragover');
        }).on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
            const input = $(this).find('input[type="file"]')[0];
            input.files = e.originalEvent.dataTransfer.files;
            $(input).trigger('change');
        });

        $('.folder-tree .tree-toggle').click(function(e) {
            e.stopPropagation();
            const li = $(this).closest('li');
            li.find('> ul').toggle();
            $(this).toggleClass('fa-chevron-right fa-chevron-down');
        });
    </script>

    @stack('scripts')
</body>
</html>
