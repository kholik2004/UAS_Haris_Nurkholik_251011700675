@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<div class="login-panel mx-auto card p-4 p-md-5 mt-3"><div class="text-center mb-4"><span class="brand-mark fs-2">HARIS RAILWAYS</span><h1 class="h3 fw-bold mt-3">Login Admin</h1><p class="text-secondary">Masuk untuk mengelola jadwal kereta.</p></div>
<form method="POST" action="{{ route('login.store') }}">@csrf
<div class="mb-3"><label class="form-label fw-semibold">Username</label><input class="form-control form-control-lg @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autofocus>@error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-4"><label class="form-label fw-semibold">Password</label><input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<button class="btn btn-primary btn-lg w-100">Masuk</button></form>
<div class="text-center small text-secondary mt-4 p-3 rounded-3" style="background:#f1f4fb">
<div class="fw-semibold text-dark mb-1">Akun Demo</div>
<div>Username: <strong>admin</strong></div>
<div>Password: <strong>password</strong></div>
</div></div>
@endsection
