@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-card">
<h1>Login</h1><p class="sub">Masuk untuk melihat pesanan dan riwayatmu.</p>
<form action="{{ route('login') }}" method="POST">
@csrf
<div class="mb-3"><div class="field"><i class="bi bi-envelope lead"></i><input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email" autocomplete="email" autofocus></div>
@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><div class="field"><i class="bi bi-lock lead"></i><input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" aria-label="Password" autocomplete="current-password"><button type="button" class="eye" data-pw="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
<button type="submit" class="btn btn-cta btn-main"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
</form>
<div class="auth-or"><span>Belum punya akun?</span></div>
<a href="{{ route('register') }}" class="btn btn-gold btn-alt">Sign Up Sekarang</a>
</div>
@endsection
