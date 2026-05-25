@extends('layouts.app')

@section('title', 'Security Monitoring')

@section('content')
<div class="page-header">
    <div>
        <h2>Security Monitoring</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Monitor security events and failed login attempts</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
        <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;color:#dc2626;">
            <i class="fas fa-exclamation-triangle me-2"></i> Failed Login Attempts
        </h5>
        @if($failedLogins->count() > 0)
            @foreach($failedLogins as $log)
            <div style="padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                <div><strong>{{ $log->user_email ?? 'Unknown' }}</strong> - {{ $log->ip_address }}</div>
                <div style="font-size:11px;color:#94a3b8;">{{ $log->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        @else
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">No failed login attempts</p>
        @endif
    </div>

    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
        <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;color:#dc2626;">
            <i class="fas fa-shield-alt me-2"></i> Critical Events
        </h5>
        @if($recentCritical->count() > 0)
            @foreach($recentCritical as $log)
            <div style="padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                <div><strong>{{ $log->user_name ?? 'System' }}</strong> {{ $log->description }}</div>
                <div style="font-size:11px;color:#94a3b8;">{{ $log->created_at->diffForHumans() }} &middot; {{ $log->ip_address }}</div>
            </div>
            @endforeach
        @else
            <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px 0;">No critical events</p>
        @endif
    </div>
</div>

<div style="margin-top:24px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
    <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Security Checklist</h5>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px;">
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>CSRF Protection Enabled</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>XSS Protection Active</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>SQL Injection Prevention</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>Role-Based Access Control</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>Audit Logging Active</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>Rate Limiting Enabled</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>Secure Session Handling</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;">
            <i class="fas fa-check-circle" style="color:#059669;"></i>
            <span>Google OAuth 2.0 Authentication</span>
        </div>
    </div>
</div>
@endsection
