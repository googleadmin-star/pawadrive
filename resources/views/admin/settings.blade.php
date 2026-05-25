@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="page-header">
    <div>
        <h2>Platform Settings</h2>
        <p style="color:#64748b;font-size:14px;margin:4px 0 0;">Configure global platform settings</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;">
            <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">General Settings</h5>

            <div class="mb-3">
                <label style="font-size:13px;font-weight:500;">Organization Name</label>
                <input type="text" name="org_name" class="form-control" value="{{ Setting::getValue('org_name', 'BOWDI') }}" style="border-radius:8px;margin-top:4px;">
            </div>

            <div class="mb-3">
                <label style="font-size:13px;font-weight:500;">Max File Upload Size (MB)</label>
                <input type="number" name="max_upload_size" class="form-control" value="{{ Setting::getValue('max_upload_size', '100') }}" style="border-radius:8px;margin-top:4px;">
            </div>

            <div class="mb-3">
                <label style="font-size:13px;font-weight:500;">Default Permission Level</label>
                <select name="default_permission" class="form-select" style="border-radius:8px;margin-top:4px;">
                    <option value="view" {{ Setting::getValue('default_permission', 'view') === 'view' ? 'selected' : '' }}>View</option>
                    <option value="comment" {{ Setting::getValue('default_permission', 'view') === 'comment' ? 'selected' : '' }}>Comment</option>
                    <option value="edit" {{ Setting::getValue('default_permission', 'view') === 'edit' ? 'selected' : '' }}>Edit</option>
                </select>
            </div>

            <div class="mb-3">
                <label style="font-size:13px;font-weight:500;">Session Lifetime (minutes)</label>
                <input type="number" name="session_lifetime" class="form-control" value="{{ Setting::getValue('session_lifetime', '120') }}" style="border-radius:8px;margin-top:4px;">
            </div>
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;">
            <h5 style="font-size:16px;font-weight:600;margin-bottom:16px;">Security Settings</h5>

            <div class="mb-3">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label style="font-size:13px;font-weight:500;">Require 2FA for Admins</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="require_2fa" value="true" {{ Setting::getValue('require_2fa', false) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label style="font-size:13px;font-weight:500;">Allow External Sharing</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="allow_external_sharing" value="true" {{ Setting::getValue('allow_external_sharing', true) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label style="font-size:13px;font-weight:500;">Audit All Activities</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="audit_all" value="true" {{ Setting::getValue('audit_all', true) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label style="font-size:13px;font-weight:500;">Rate Limit (requests/minute)</label>
                <input type="number" name="rate_limit" class="form-control" value="{{ Setting::getValue('rate_limit', '60') }}" style="border-radius:8px;margin-top:4px;">
            </div>
        </div>
    </div>

    <div style="margin-top:24px;display:flex;gap:12px;">
        <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Settings</button>
    </div>
</form>
@endsection
