@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
<div class="auth-card">
<h1>Lupa Password</h1>
<p class="sub">Masukkan email akunmu, kami kirim link untuk membuat password baru.</p>

@if(session('status'))
<div class="alert alert-success">{{ session('status') }}</div>
@endif

<form action="{{ route('password.email') }}" method="POST">
@csrf
<div class="mb-4"><div class="field"><i class="bi bi-envelope lead"></i><input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email" autocomplete="email" required autofocus></div>
@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<button type="submit" class="btn btn-cta btn-main"><i class="bi bi-send me-2"></i>Kirim Link Reset</button>
</form>
<div class="auth-or"><span>Ingat password?</span></div>
<a href="{{ route('login') }}" class="btn btn-gold btn-alt">Kembali ke Login</a>
</div>
@endsection
