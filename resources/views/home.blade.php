@extends('layouts.store')

@section('title', 'Joki Game Gacha | Paimon Store')

@section('content')
<header class="hero"><img src="{{ asset('img/hero.webp') }}" class="hero-art" alt="">
<div class="container"><span class="eyebrow"><i class="bi bi-stars me-1"></i>Teman untuk setiap petualangan</span>
<h1>Joki Game Gacha yang <span class="acc">Aman,</span> <span class="acc">Transparan,</span> dan Terpercaya</h1>
<p class="lead">Bantu selesaikan farming, eksplorasi, quest, event, dan berbagai kebutuhan akun game gacha dengan proses yang jelas dan pelayanan responsif.</p>
<div class="d-flex flex-wrap gap-3"><a href="#games" class="btn btn-cta btn-lg">ORDER SEKARANG <i class="bi bi-arrow-up-right ms-1"></i></a><a href="#games" class="btn btn-gold btn-lg">LIHAT LAYANAN <i class="bi bi-arrow-down ms-1"></i></a></div>
<div class="stats"><div><b>2000+</b><span>Pengguna puas</span></div><div><b>4.9/5</b><span>Rating layanan</span></div><div><b>24 jam</b><span>Respon cepat</span></div></div></div></header>

<section id="games"><div class="container"><div class="sec-title"><h2>Game yang Kami Layani</h2><p class="muted">Pilih game, lalu lihat layanan yang tersedia.</p></div>
<div class="row g-4">
@forelse($games as $game)
<div class="col-md-4"><a href="{{ route('games.show', $game->slug) }}" class="gm">
    @include('partials.game-art', ['game' => $game, 'base' => 'art'])
    <div class="body"><h5>{{ $game->nama_game }}</h5><p>{{ $game->deskripsi }}</p>
    <span class="go2">
        @if($game->services_min_harga)
            Mulai Rp {{ number_format($game->services_min_harga, 0, ',', '.') }}
        @else
            Layanan segera hadir
        @endif
        <i class="bi bi-arrow-right ms-1"></i></span></div></a></div>
@empty
<div class="col-12"><div class="glass p-5 text-center"><i class="bi bi-controller fs-1 gold"></i><h5 class="mt-3">Belum ada game</h5><p class="muted mb-0">Game akan tampil di sini setelah ditambahkan oleh admin.</p></div></div>
@endforelse
</div></div></section>

<section id="cara-order"><div class="container"><div class="sec-title"><h2>Cara Order</h2><p class="muted">Empat langkah, tanpa ribet.</p></div><div class="row g-4">
@foreach([
    ['Pilih layanan', 'Tentukan game dan jenis joki dari menu Layanan.'],
    ['Isi data akun', 'Masukkan UID, server, dan catatan khusus.'],
    ['Konfirmasi pesanan', 'Cek ringkasan harga lalu buat pesanan.'],
    ['Pantau status', 'Lihat progres di History dan unduh e-receipt.'],
] as $i => $step)
<div class="col-md-6 col-lg-3"><div class="step"><div class="n">{{ $i + 1 }}</div><h6>{{ $step[0] }}</h6><p>{{ $step[1] }}</p></div></div>
@endforeach
</div></div></section>

<section><div class="container"><div class="sec-title"><h2>Lebih dari 2000 pengguna telah mencoba</h2></div><div class="row g-4">
@foreach([
    ['aether_main', 'A', 'Abyss selesai dalam 2 hari, akun aman dan progres dikabari terus.'],
    ['trailblazer22', 'T', 'Harga jelas, tidak ada biaya tambahan. Langsung order lagi bulan depan.'],
    ['wise_main', 'W', 'Explorasi 100% rapi, booster ramah dan cepat membalas chat.'],
    ['proxy_zzz', 'P', 'Hollow Zero beres sebelum event berakhir. Recommended!'],
] as $t)
<div class="col-md-6"><div class="glass p-4 h-100"><div class="who"><div class="av">{{ $t[1] }}</div><div><strong>&#64;{{ $t[0] }}</strong><span>@for($s = 0; $s < 5; $s++)<i class="bi bi-star-fill"></i>@endfor</span></div></div><p class="mb-0 muted">{{ $t[2] }}</p></div></div>
@endforeach
</div></div></section>

<section id="faq"><div class="container" style="max-width:760px"><div class="sec-title"><h2>FAQ</h2></div><div class="accordion" id="faqAcc">
@foreach([
    ['Apakah akun saya aman?', 'Pengerjaan dilakukan booster berpengalaman dengan data akun yang dijaga. Kami sarankan ganti password setelah pesanan selesai.'],
    ['Berapa lama pengerjaannya?', 'Estimasi tertera di setiap layanan di halaman game, umumnya 2 sampai 7 hari tergantung jenis joki.'],
    ['Bagaimana cara memantau pesanan?', 'Buka halaman History untuk melihat status Pending, Proses, atau Selesai, lalu unduh e-receipt kapan saja.'],
    ['Apakah bisa request karakter atau tim tertentu?', 'Bisa. Tulis kebutuhanmu di kolom catatan saat membuat pesanan.'],
] as $i => $faq)
<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#f{{ $i }}">{{ $faq[0] }}</button></h2>
<div id="f{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faqAcc"><div class="accordion-body">{{ $faq[1] }}</div></div></div>
@endforeach
</div></div></section>

<footer id="contact"><div class="container"><div class="fb mb-1"><i class="bi bi-stars gold me-1"></i>PAIMON STORE</div><p class="muted mb-3">Joki game gacha yang aman, transparan, dan terpercaya.</p>
<a href="https://instagram.com" class="soc" aria-label="Instagram"><i class="bi bi-instagram"></i></a><a href="https://wa.me/{{ config('paimon.whatsapp') }}" class="soc" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
<p class="muted small mt-4 mb-0">&copy; {{ date('Y') }} Paimon Store. Semua hak dilindungi.</p></div></footer>
@endsection
