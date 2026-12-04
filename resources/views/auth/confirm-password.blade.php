@extends('layouts.auth')

@section('title', 'Konfirmasi Password')

@section('content')
<div class="auth-card">
<h1>Konfirmasi Password</h1>
<p class="sub">Ini area yang aman. Konfirmasi passwordmu sebelum melanjutkan.</p>

<form action="{{ route('password.confirm') }}" method="POST">
@csrf
<div class="mb-4"><div class="field"><i class="bi bi-lock lead"></i><input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" aria-label="Password" autocomplete="current-password" required autofocus><button type="button" class="eye" data-pw="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<button type="submit" class="btn btn-cta btn-main">Konfirmasi</button>
</form>
</div>
@endsection
