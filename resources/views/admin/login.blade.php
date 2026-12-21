@extends('layouts.admin')
@section('title', 'Masuk admin')
@section('content')
<div class="admin-login">
    <h1>Masuk admin</h1>
    <p>Kelola artikel dan lihat klik reservasi website.</p>
    <form action="{{ route('admin.login.store') }}" method="post" class="admin-form" data-admin-form>
        @csrf
        <label for="username">Username<input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required maxlength="64"></label>
        <label for="password">Password<input id="password" type="password" name="password" autocomplete="current-password" required></label>
        <button class="button" type="submit">Masuk admin</button>
        <p role="status" data-save-status hidden>Memeriksa login…</p>
    </form>
</div>
@endsection

