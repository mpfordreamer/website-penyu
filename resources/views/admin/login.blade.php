@extends('layouts.admin')
@section('title', 'Masuk admin')
@section('content')
<div class="admin-login">
    <h1>Masuk admin</h1>
    <p>Kelola artikel dan lihat klik reservasi website.</p>
    <form action="{{ route('admin.login.store') }}" method="post" class="admin-form" data-admin-form>
        @csrf
        <label for="username">Username<input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required maxlength="64"></label>
        <div class="admin-password-field">
            <label for="password">Password</label>
            <div class="admin-password-control">
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                <button class="admin-password-toggle" type="button" aria-label="Tampilkan password" aria-controls="password" data-password-toggle hidden>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                        <path d="m3 3 18 18" data-password-slash hidden />
                    </svg>
                </button>
            </div>
        </div>
        <button class="button" type="submit">Masuk admin</button>
        <p role="status" data-save-status hidden>Memeriksa login…</p>
    </form>
</div>
@endsection

