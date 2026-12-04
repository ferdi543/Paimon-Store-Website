@extends('layouts.auth')

@section('title', 'Verifikasi Email')

@section('content')
<div class="auth-card">
<h1>Verifikasi Email</h1>
<p class="sub">Terima kasih sudah mendaftar! Klik link verifikasi yang kami kirim ke emailmu. Belum menerima? Kami bisa kirim ulang.</p>

@if(session('status') == 'verification-link-sent')
<div class="alert alert-success">Link verifikasi baru sudah dikirim ke email yang kamu daftarkan.</div>
@endif

<form action="{{ route('verification.send') }}" method="POST" class="mb-3">
@csrf
<button type="submit" class="btn btn-cta btn-main"><i class="bi bi-envelope-arrow-up me-2"></i>Kirim Ulang Email Verifikasi</button>
</form>

<form action="{{ route('logout') }}" method="POST">
@csrf
<button type="submit" class="btn btn-gold btn-alt"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
</form>
</div>
@endsection
