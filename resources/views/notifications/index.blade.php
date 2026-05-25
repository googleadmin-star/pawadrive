@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-header">
    <div>
        <h2>Notifications</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Stay updated with platform activities</p>
    </div>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button type="submit" class="btn-secondary"><i class="fas fa-check-double"></i> Mark All Read</button>
    </form>
</div>

<div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;">
    @forelse($notifications as $notification)
    <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:12px;{{ $notification->read_at ? '' : 'background:#f0f7ff;' }}">
        <div style="width:40px;height:40px;border-radius:10px;background:{{ $notification->read_at ? '#f1f5f9' : '#dbeafe' }};display:flex;align-items:center;justify-content:center;color:{{ $notification->read_at ? '#94a3b8' : '#2563eb' }};">
            <i class="fas fa-bell"></i>
        </div>
        <div style="flex:1;">
            <div style="font-size:14px;font-weight:{{ $notification->read_at ? '400' : '500' }};">{{ $notification->data['message'] ?? 'Notification' }}</div>
            <div style="font-size:12px;color:#94a3b8;margin-top:2px;">{{ $notification->created_at->diffForHumans() }}</div>
        </div>
        @if(!$notification->read_at)
        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
            @csrf
            <button type="submit" class="btn-secondary" style="padding:4px 10px;font-size:12px;"><i class="fas fa-check"></i></button>
        </form>
        @endif
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-bell"></i>
        <h4>No notifications</h4>
        <p>You're all caught up!</p>
    </div>
    @endforelse
</div>

<div style="margin-top:16px;">{{ $notifications->links() }}</div>
@endsection
