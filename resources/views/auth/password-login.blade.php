@extends('layouts.app')

@section('title', 'Password Sign In')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);padding:20px;">
    <div style="width:100%;max-width:420px;">
        <div style="text-align:center;margin-bottom:32px;">
            <a href="{{ route('login') }}" style="color:rgba(255,255,255,0.7);text-decoration:none;font-size:14px;">
                <i class="fas fa-arrow-left me-2"></i> Back to sign in
            </a>
        </div>

        <div style="background:#fff;border-radius:16px;padding:32px;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
            <h2 style="font-size:20px;font-weight:700;margin-bottom:4px;">Password Sign In</h2>
            <p style="color:#64748b;font-size:14px;margin-bottom:24px;">Enter your @bowdi.org credentials</p>

            <form method="POST" action="{{ route('login.password.submit') }}">
                @csrf

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#475569;margin-bottom:6px;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;"
                           placeholder="you@bowdi.org" required>
                </div>

                <div style="margin-bottom:24px;">
                    <label style="display:block;font-size:13px;font-weight:600;color:#475569;margin-bottom:6px;">Password</label>
                    <input type="password" name="password"
                           style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;"
                           placeholder="Enter your password" required>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#64748b;">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                </div>

                <button type="submit" style="width:100%;padding:12px;background:#2563eb;color:#fff;border:none;border-radius:10px;font-weight:600;font-size:15px;cursor:pointer;transition:background 0.2s;"
                        onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                    <i class="fas fa-lock me-2"></i> Sign In
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
