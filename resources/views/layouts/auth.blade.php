<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') | Paimon Store</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('assets/style.css') }}" rel="stylesheet"></head><body>
<div class="auth3"><img src="{{ asset('img/hero.webp') }}" class="auth-bg" alt="">
<a href="{{ route('home') }}" class="pg-back auth-home"><i class="bi bi-arrow-left"></i>Kembali ke Beranda</a>
@yield('content')
</div>
<script>document.querySelectorAll('[data-pw]').forEach(b=>b.addEventListener('click',()=>{const i=document.getElementById(b.dataset.pw),s=i.type==='password';i.type=s?'text':'password';b.querySelector('i').className='bi '+(s?'bi-eye-slash':'bi-eye')}))</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
