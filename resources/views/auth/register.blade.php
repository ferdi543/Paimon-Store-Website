@extends('layouts.auth')

@section('title', 'Sign Up')

@section('content')
<div class="auth-card wide">
<h1>Sign Up</h1><p class="sub">Silakan buat akun barumu.</p>
<form action="{{ route('register') }}" method="POST">
@csrf
<div class="row g-3 mb-3">
<div class="col-md-6"><div class="field"><i class="bi bi-person lead"></i><input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama" aria-label="Nama" autocomplete="name" autofocus></div>
@error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><div class="field"><i class="bi bi-envelope lead"></i><input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email" autocomplete="email"></div>
@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><div class="field"><i class="bi bi-lock lead"></i><input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" aria-label="Password" autocomplete="new-password"><button type="button" class="eye" data-pw="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><div class="field"><i class="bi bi-shield-lock lead"></i><input type="password" id="password2" name="password_confirmation" class="form-control" placeholder="Ulangi Password" aria-label="Ulangi Password" autocomplete="new-password"><button type="button" class="eye" data-pw="password2" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div></div></div>
<button type="submit" class="btn btn-cta btn-main"><i class="bi bi-person-plus me-2"></i>Sign Up</button>
</form>
<div class="auth-or"><span>Sudah punya akun?</span></div>
<a href="{{ route('login') }}" class="btn btn-gold btn-alt">Login Sekarang</a>
</div>
@endsection
