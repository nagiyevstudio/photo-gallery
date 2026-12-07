@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h2>Settings</h2>
        <p>Manage your admin account credentials</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
        <span>Back to Dashboard</span>
    </a>
</div>

<div class="card" style="max-width: 560px;">
    <h3 class="card-title">Change Admin Password</h3>

    <form action="{{ route('admin.settings.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="email" class="form-label">Admin Email</label>
            <input
                type="email"
                id="email"
                class="form-control"
                value="{{ $admin->email }}"
                disabled
            >
        </div>

        <div class="form-group">
            <label for="current_password" class="form-label">Current Password</label>
            <input
                type="password"
                name="current_password"
                id="current_password"
                class="form-control @error('current_password') is-invalid @enderror"
                autocomplete="current-password"
                required
            >
            @error('current_password')
                <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">New Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
                autocomplete="new-password"
                minlength="8"
                required
            >
            @error('password')
                <span style="color: var(--danger); font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 28px;">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>

        <div class="form-actions" style="display: flex; gap: 16px; border-top: 1px solid var(--border-color); padding-top: 24px;">
            <button type="submit" class="btn btn-primary">
                <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                <span>Update Password</span>
            </button>
        </div>
    </form>
</div>
@endsection
