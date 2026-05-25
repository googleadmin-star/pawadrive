@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);padding:20px;">
    <div style="width:100%;max-width:440px;">
        <div style="text-align:center;margin-bottom:32px;">
            <div style="width:64px;height:64px;background:rgba(255,255,255,0.15);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <span style="color:#fff;font-size:28px;font-weight:700;">P</span>
            </div>
            <h1 style="color:#fff;font-size:28px;font-weight:700;margin-bottom:4px;">PawaDrive</h1>
            <p style="color:rgba(255,255,255,0.7);font-size:14px;">BOWDI Enterprise Collaboration Platform</p>
        </div>

        <div style="background:#fff;border-radius:16px;padding:32px;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <h2 style="font-size:20px;font-weight:700;margin-bottom:4px;">Welcome back</h2>
            <p style="color:#64748b;font-size:14px;margin-bottom:24px;">Sign in with your @bowdi.org account</p>

            @if(session('error'))
            <div class="alert alert-danger" style="border-radius:8px;font-size:13px;">{{ session('error') }}</div>
            @endif

            <a href="{{ route('auth.google') }}"
               style="display:flex;align-items:center;justify-content:center;gap:12px;width:100%;padding:12px;border:2px solid #e5e7eb;border-radius:10px;text-decoration:none;color:#1e293b;font-weight:500;font-size:15px;transition:all 0.2s;"
               onmouseover="this.style.borderColor='#2563eb';this.style.background='#f0f7ff';"
               onmouseout="this.style.borderColor='#e5e7eb';this.style.background='transparent';">
                <svg width="20" height="20" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Sign in with Google Workspace
            </a>

            <div style="display:flex;align-items:center;gap:16px;margin:20px 0;">
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
                <span style="color:#94a3b8;font-size:13px;">or</span>
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
            </div>

            <a href="{{ route('login.password') }}" style="display:block;text-align:center;padding:12px;border-radius:10px;background:#f8fafc;color:#475569;text-decoration:none;font-weight:500;font-size:14px;transition:all 0.2s;" onmouseover="this.style.background='#f1f5f9';" onmouseout="this.style.background='#f8fafc';">
                <i class="fas fa-lock me-2"></i> Sign in with Password
            </a>
        </div>

        <p style="text-align:center;color:rgba(255,255,255,0.5);font-size:12px;margin-top:24px;">
            &copy; {{ date('Y') }} BOWDI. All rights reserved. Powered by PawaDrive.
        </p>
    </div>
</div>
@endsection
