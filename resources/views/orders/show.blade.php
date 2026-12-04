@extends('layouts.store')

@section('title', 'Pembayaran '.$order->invoice.' | Paimon Store')

@section('content')
@php
    $st    = $order->effective_status; // unpaid | paid | antrian | dikerjakan | selesai | expired
    $money = fn ($n) => number_format($n, 0, ',', '.');
    $badge = fn ($t, $c) => '<span class="pg-b '.$c.'">'.$t.'</span>';

    $M = [
        'unpaid'  => ['c' => 'unpaid',  't' => 'Menunggu Pembayaran',      's' => 'Silakan lakukan pembayaran dengan metode yang kamu pilih.', 'ps' => $badge('UNPAID', 'u'),  'ts' => $badge('PENDING', 'a'),    'm' => 'Pesanan dibuat. Mohon selesaikan pembayaran.',         'step' => 1],
        'paid'    => ['c' => 'paid',    't' => 'Pembayaran Diterima',      's' => 'Pesananmu sudah dibayar dan menunggu giliran dikerjakan.',  'ps' => $badge('PAID', 'g'),    'ts' => $badge('DIBAYAR', 'g'),    'm' => 'Pembayaran diterima, menunggu giliran dikerjakan.',  'step' => 2],
        'antrian' => ['c' => 'paid',    't' => 'Pesanan Dalam Antrian',    's' => 'Pembayaran diterima. Pesananmu sedang menunggu giliran.',   'ps' => $badge('PAID', 'g'),    'ts' => $badge('ANTRIAN', 'a'),    'm' => 'Pesanan dalam antrian pengerjaan.',                  'step' => 2],
        'dikerjakan' => ['c' => 'dikerjakan', 't' => 'Pesanan Sedang Dikerjakan', 's' => 'Booster sedang mengerjakan pesananmu.',                     'ps' => $badge('PAID', 'g'),    'ts' => $badge('DIKERJAKAN', 'b'), 'm' => 'Pesananmu sedang dikerjakan.',                       'step' => 2],
        'selesai' => ['c' => 'selesai', 't' => 'Transaksi Selesai',        's' => 'Terima kasih sudah order di Paimon Store!',                  'ps' => $badge('PAID', 'g'),    'ts' => $badge('SELESAI', 'g'),    'm' => 'Pesanan selesai dikerjakan.',                         'step' => 4],
        'expired' => ['c' => 'expired', 't' => 'Pembayaran Kedaluwarsa',   's' => 'Waktu pembayaran habis. Silakan buat pesanan baru.',         'ps' => $badge('EXPIRED', 'x'), 'ts' => $badge('DIBATALKAN', 'x'), 'm' => 'Waktu pembayaran habis.',                               'step' => 1],
    ][$st];

    $steps = [
        ['bi-receipt', 'Transaksi Dibuat', 'Transaksi telah berhasil dibuat'],
        ['bi-wallet2', 'Pembayaran', 'Silakan melakukan pembayaran'],
        ['bi-gear', 'Dikerjakan', 'Pesanan sedang dikerjakan booster.'],
        ['bi-check2-circle', 'Transaksi Selesai', 'Transaksi telah berhasil dilakukan.'],
    ];

    // detail metode pembayaran dari config (type: qr | va | store)
    $method = collect(config('paimon.payment_methods'))->flatten(1)->firstWhere('name', $order->metode_bayar) ?? ['type' => 'qr'];
    $digits = str_pad((string) $order->id, 11, '0', STR_PAD_LEFT);
@endphp

<div class="pg-banner {{ $M['c'] }}"><div class="container text-center"><h1>{{ $M['t'] }}</h1><p class="mb-0">{{ $M['s'] }}</p></div></div>
<main class="container pg-wrap">
<a href="{{ route('home') }}" class="pg-back d-print-none"><i class="bi bi-arrow-left"></i>Kembali ke Beranda</a>

<h6 class="pg-h">Progress Transaksi</h6>
<div class="pg-steps">
@foreach($steps as $i => $x)
@php
    $cl = $i < $M['step'] ? 'done' : ($i === $M['step'] ? 'on' : '');
    if ($st === 'expired' && $i === 1) $cl = 'fail';
    if ($st === 'selesai') $cl = 'done';
@endphp
<div class="pg-step {{ $cl }}"><div class="dot"><i class="bi {{ $cl === 'done' ? 'bi-check-lg' : ($cl === 'fail' ? 'bi-x-lg' : $x[0]) }}"></i></div><b>{{ $x[1] }}</b><small>{{ $x[2] }}</small></div>
@endforeach
</div>

@if($st === 'dikerjakan' && $order->started_at)
<div class="mt-4"><span class="pg-timer run"><i class="bi bi-stopwatch me-2"></i>Sudah dikerjakan&nbsp;<b id="pgRun" data-start="{{ $order->started_at->timestamp }}">{{ $order->elapsed_label }}</b></span>@if($order->total_estimasi_jam)<span class="muted small ms-3">Estimasi total {{ $order->total_estimasi_jam }} jam</span>@endif</div>
@endif

@if($st === 'unpaid')
<div class="mt-4"><span class="pg-timer"><i class="bi bi-clock me-2"></i><span id="pgTimer" data-expire="{{ $order->expires_at->timestamp }}"></span></span></div>
@endif

<div class="row g-4 mt-1">
<div class="col-lg-6">
<div class="glass p-3 mb-3"><div class="d-flex gap-3 align-items-start">
<div class="pg-art">@include('partials.game-art', ['game' => $order->game, 'base' => 'gicon'])<div class="pg-gn">{{ $order->game->nama_game }}</div></div>
<div class="flex-grow-1 pg-info"><h6 class="pg-h mb-2">Informasi Akun</h6>
<div class="pg-r2"><span>Login via</span><span>: {{ $order->login_via }}</span></div>
<div class="pg-r2"><span>Akun</span><span>: {{ $order->account_email }}</span></div>
<div class="pg-r2"><span>Server</span><span>: {{ $order->server }}</span></div>
<div class="pg-r2"><span>WhatsApp</span><span>: +62 {{ $order->whatsapp }}</span></div>
@if($order->catatan)<div class="pg-r2"><span>Catatan</span><span>: {{ $order->catatan }}</span></div>@endif
</div></div></div>

<button class="pg-acc" type="button" data-bs-toggle="collapse" data-bs-target="#pgDetail" aria-expanded="true">Rincian Pembayaran<i class="bi bi-chevron-down"></i></button>
<div class="collapse show" id="pgDetail"><div class="pg-box">
@foreach($order->items as $i)
<div class="pg-r"><span>{{ $i->nama_layanan }} <b class="text-white">&times;{{ $i->qty }}</b></span><span>Rp {{ $money($i->harga * $i->qty) }}</span></div>
@endforeach
<hr><div class="pg-r"><span>Subtotal</span><span>Rp {{ $money($order->subtotal) }}</span></div><div class="pg-r"><span>Biaya</span><span>Rp {{ $money($order->biaya) }}</span></div></div></div>
<div class="pg-total"><b>Total Pembayaran</b><span><b class="gold">Rp {{ $money($order->total) }}</b><button type="button" class="pg-copy" data-copy="{{ $order->total }}" aria-label="Salin total"><i class="bi bi-clipboard"></i></button></span></div>
</div>

<div class="col-lg-6">
<div class="mb-4"><div class="muted">Metode Pembayaran</div><div class="text-white fw-bold">{{ $order->metode_bayar }}</div></div>
<div class="pg-kv"><span>Nomor Invoice</span><span class="text-white fw-bold">{{ $order->invoice }} <button type="button" class="pg-copy" data-copy="{{ $order->invoice }}" aria-label="Salin invoice"><i class="bi bi-clipboard"></i></button></span></div>
<div class="pg-kv"><span>Status Pembayaran</span><span>{!! $M['ps'] !!}</span></div>
<div class="pg-kv"><span>Status Transaksi</span><span>{!! $M['ts'] !!}</span></div>
<div class="pg-kv"><span>Pesan</span><span class="text-white fw-bold">{{ $M['m'] }}</span></div>
<div class="d-flex align-items-center flex-wrap gap-3 mt-2 d-print-none"><a href="{{ route('orders.show', $order->invoice) }}" class="btn btn-gold btn-sm"><i class="bi bi-arrow-clockwise me-1"></i>Perbarui Status</a><small class="muted">Terakhir diperbarui {{ now()->format('H:i:s') }}</small></div>

@if($st === 'unpaid')
<div class="mt-4">
@if($method['type'] === 'va')
<div class="pg-box"><div class="muted small">Nomor Virtual Account {{ $order->metode_bayar }}</div><div class="d-flex align-items-center gap-2"><b class="fs-4 text-white">{{ ($method['prefix'] ?? '').$digits }}</b><button type="button" class="pg-copy" data-copy="{{ ($method['prefix'] ?? '').$digits }}" aria-label="Salin nomor VA"><i class="bi bi-clipboard"></i></button></div><div class="muted small mt-2">Transfer sesuai total pembayaran ke nomor di atas.</div></div>
@elseif($method['type'] === 'store')
<div class="pg-box"><div class="muted small">Kode Pembayaran {{ $order->metode_bayar }}</div><div class="d-flex align-items-center gap-2"><b class="fs-4 text-white">PS{{ $digits }}</b><button type="button" class="pg-copy" data-copy="PS{{ $digits }}" aria-label="Salin kode"><i class="bi bi-clipboard"></i></button></div><div class="muted small mt-2">Tunjukkan kode ini ke kasir.</div></div>
@else
<div id="qrWrap"><div id="qr" data-text="PAIMONSTORE|{{ $order->invoice }}|{{ $order->total }}"></div></div>
<button type="button" class="btn btn-cta mt-2" id="qrDl" data-file="qr-{{ $order->invoice }}.png" style="width:224px">Unduh Kode QR</button>
<div class="muted small mt-2" style="width:224px">Screenshot jika QR Code tidak bisa di download.</div>
@endif
</div>
@endif

<a href="https://wa.me/{{ config('paimon.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-cta w-100 mt-4"><i class="bi bi-whatsapp me-2"></i>Contact Us</a>
@if($order->has_receipt)
<a href="{{ route('orders.receipt', $order->invoice) }}" class="btn btn-gold w-100 mt-2">Lihat E-Receipt</a>
@endif
<a href="{{ route('orders.index') }}" class="btn btn-gold w-100 mt-2">Lihat History</a>
</div></div>
</main>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
function copy(t,btn){const ok=()=>{btn.innerHTML='<i class="bi bi-check2"></i>';setTimeout(()=>btn.innerHTML='<i class="bi bi-clipboard"></i>',1500)};
if(navigator.clipboard)navigator.clipboard.writeText(t).then(ok,ok);else{const a=document.createElement('textarea');a.value=t;document.body.appendChild(a);a.select();try{document.execCommand('copy')}catch(e){}a.remove();ok()}}
document.querySelectorAll('[data-copy]').forEach(b=>b.addEventListener('click',()=>copy(b.dataset.copy,b)));

/* Hitung mundur batas bayar. Waktu kedaluwarsa dari server (data-expire, detik epoch). */
const timer=document.getElementById('pgTimer');
if(timer){const end=+timer.dataset.expire*1000;
function tick(){const s=Math.floor((end-Date.now())/1000);if(s<=0){location.reload();return}
timer.textContent=Math.floor(s/3600)+' Jam  '+String(Math.floor(s%3600/60)).padStart(2,'0')+' Menit  '+String(s%60).padStart(2,'0')+' Detik'}
tick();setInterval(tick,1000)}

/* Lama pengerjaan berjalan (sejak admin menekan "Dikerjakan"). */
const run=document.getElementById('pgRun');
if(run){const st=+run.dataset.start*1000;
function tickRun(){const s=Math.max(0,Math.floor((Date.now()-st)/1000));
run.textContent=Math.floor(s/3600)+' jam '+String(Math.floor(s%3600/60)).padStart(2,'0')+' menit '+String(s%60).padStart(2,'0')+' detik'}
tickRun();setInterval(tickRun,1000)}

/* QR code (hanya untuk e-money) */
const qr=document.getElementById('qr');
if(qr&&window.QRCode){new QRCode(qr,{text:qr.dataset.text,width:200,height:200,colorDark:'#000000',colorLight:'#ffffff'});
document.getElementById('qrDl').addEventListener('click',e=>{const cv=qr.querySelector('canvas'),im=qr.querySelector('img'),a=document.createElement('a');a.href=cv?cv.toDataURL('image/png'):im.src;a.download=e.currentTarget.dataset.file;a.click()})}

/* Muat ulang halaman tiap 30 detik selama pesanan belum selesai/kedaluwarsa,
   supaya status yang diubah admin ikut terlihat. */
@if(in_array($st, ['unpaid', 'paid', 'antrian', 'dikerjakan']))
setTimeout(()=>location.reload(),30000);
@endif
</script>
@endpush
