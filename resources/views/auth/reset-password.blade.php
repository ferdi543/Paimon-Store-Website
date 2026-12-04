@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="auth-card">
<h1>Reset Password</h1>
<p class="sub">Buat password baru untuk akunmu.</p>

<form action="{{ route('password.store') }}" method="POST">
@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}">

<div class="mb-3"><div class="field"><i class="bi bi-envelope lead"></i><input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email" autocomplete="username" required autofocus></div>
@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>

<div class="mb-3"><div class="field"><i class="bi bi-lock lead"></i><input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password baru" aria-label="Password baru" autocomplete="new-password" required><button type="button" class="eye" data-pw="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>

<div class="mb-4"><div class="field"><i class="bi bi-lock-fill lead"></i><input type="password" id="password_confirmation" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Konfirmasi password" aria-label="Konfirmasi password" autocomplete="new-password" required></div>
@error('password_confirmation')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>

<button type="submit" class="btn btn-cta btn-main"><i class="bi bi-check2-circle me-2"></i>Reset Password</button>
</form>
</div>
@endsection
