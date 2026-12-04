@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
@php
    $labels = ['unpaid' => 'Pending', 'paid' => 'Dibayar', 'antrian' => 'Antrian', 'dikerjakan' => 'Dikerjakan', 'selesai' => 'Selesai', 'expired' => 'Kedaluwarsa'];
    $tab = fn ($o) => $o->effective_status;
    $count = fn (string $s) => $orders->filter(fn ($o) => $tab($o) === $s)->count();
@endphp

<div class="ph d-flex justify-content-between align-items-center flex-wrap gap-2">
    <p class="mb-0">Pantau pesanan masuk dan ubah statusnya sesuai progres pengerjaan.</p>
    <span class="badge {{ $availableBoosters === 0 ? 'bg-warning text-dark' : 'b-selesai' }} px-3 py-2">
        <i class="bi {{ $availableBoosters === 0 ? 'bi-exclamation-triangle-fill' : 'bi-person-check-fill' }} me-1"></i>
        {{ $availableBoosters }}/{{ $totalBoosters }} penjoki tersedia
    </span>
</div>

@if($availableBoosters === 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-3" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div><strong>Penjoki sedang penuh!</strong> Semua penjoki sedang sibuk menjoki ({{ $busyBoosters }}/{{ $totalBoosters }}). Pesanan yang dicoba masuk ke <b>Dikerjakan</b> akan otomatis masuk ke <b>Antrian</b> sampai ada penjoki yang selesai.</div>
</div>
@endif

<div class="ord-tools">
<div class="ord-tabs" role="tablist" aria-label="Filter status">
<button type="button" class="on" data-filter="all" role="tab" aria-selected="true">Semua <span>{{ $orders->count() }}</span></button>
@foreach($labels as $key => $label)
<button type="button" data-filter="{{ $key }}" role="tab" aria-selected="false"><i class="dot s-{{ $key }}"></i>{{ $label }} <span>{{ $count($key) }}</span></button>
@endforeach
</div>
<form method="GET" action="{{ route('admin.orders.index') }}" class="tools mb-0"><div class="search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari ID, customer, atau game" aria-label="Cari"></div></form>
</div>

<div class="ord-list" id="ordList">
@forelse($orders as $o)
@php
    $eff = $o->effective_status;
    $wa = preg_replace('/^0/', '62', $o->whatsapp);
@endphp
<article class="ord s-{{ $eff }}" data-status="{{ $tab($o) }}">
<header class="ord-head">
<div class="ord-id"><b>{{ $o->invoice }}</b><small>{{ $o->created_at->format('d M Y, H:i') }}</small></div>
<span class="ord-pill s-{{ $eff }}">{{ $o->status_label }}</span>
</header>

<div class="ord-body">
<div class="ord-cell">
<span class="k">Customer</span>
<b>{{ $o->user->name }}</b>
@if($o->whatsapp)<a class="ord-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i>{{ $o->whatsapp }}</a>@endif
</div>

<div class="ord-cell">
<span class="k">Game dan akun</span>
<b>{{ $o->game->nama_game }}</b>
<span class="ord-acc"><span class="muted">{{ $o->server }}</span></span>
<span class="ord-acc"><code>{{ $o->account_email }}</code><button type="button" class="ord-copy" data-copy="{{ $o->account_email }}" aria-label="Salin akun {{ $o->account_email }}"><i class="bi bi-clipboard"></i></button></span>
</div>

<div class="ord-cell ord-items">
<span class="k">Layanan</span>
<ul>
@foreach($o->items as $i)
<li><span>{{ $i->nama_layanan }}</span><em>&times;{{ $i->qty }}</em></li>
@endforeach
</ul>
@if($o->total_estimasi_jam)<small class="muted">Estimasi {{ $o->total_estimasi_jam }} jam</small>@endif
@if($o->status === 'antrian')<small class="text-warning"><i class="bi bi-hourglass-split"></i> Menunggu penjoki kosong (timer belum berjalan)</small>@endif
@if($o->status === 'dikerjakan' && $o->booster && $o->started_at)<small class="ord-run" data-start="{{ $o->started_at->timestamp }}" data-server="{{ now()->timestamp }}"><i class="bi bi-stopwatch"></i> {{ $o->booster->nama }} &middot; sejak {{ $o->started_at->format('d M, H:i') }} &middot; <span class="ord-elapsed">{{ $o->elapsed_label }}</span></small>@endif
</div>

<div class="ord-cell ord-total">
<span class="k">Total bayar</span>
<b>Rp {{ number_format($o->total, 0, ',', '.') }}</b>
<small class="muted">{{ $o->metode_bayar }}</small>
</div>
</div>

<footer class="ord-foot">
<span class="muted small">Ubah status</span>
<form action="{{ route('admin.orders.update', $o->id) }}" method="POST" class="seg">
@csrf @method('PATCH')
@foreach(['unpaid' => 'Pending', 'paid' => 'Dibayar', 'antrian' => 'Antrian', 'dikerjakan' => 'Dikerjakan', 'selesai' => 'Selesai'] as $val => $label)
<button type="submit" name="status" value="{{ $val }}" class="seg-{{ $val }} {{ $o->status === $val ? 'on' : '' }}" @if($o->status === $val) aria-current="true" @endif @if($val === 'selesai' && $o->status !== 'selesai') onclick="return confirm('Tandai pesanan {{ $o->invoice }} sebagai selesai?')" @endif @if($val === 'dikerjakan' && $o->status !== 'dikerjakan') onclick="return confirm('Mulai pengerjaan {{ $o->invoice }}? Timer pengerjaan akan mulai berjalan sekarang.')" @endif>{{ $label }}</button>
@endforeach
</form>
</footer>
</article>
@empty
<div class="ord-empty glass"><i class="bi bi-inbox"></i><p>{{ request('q') ? 'Tidak ada pesanan yang cocok dengan pencarian.' : 'Belum ada pesanan masuk.' }}</p></div>
@endforelse
<div class="ord-empty glass" id="ordNone" hidden><i class="bi bi-funnel"></i><p>Tidak ada pesanan dengan status ini.</p></div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var cards = document.querySelectorAll('#ordList .ord'), none = document.getElementById('ordNone');
  document.querySelectorAll('.ord-tabs button').forEach(function (b) {
    b.addEventListener('click', function () {
      var f = b.dataset.filter, shown = 0;
      document.querySelectorAll('.ord-tabs button').forEach(function (x) {
        var on = x === b; x.classList.toggle('on', on); x.setAttribute('aria-selected', on);
      });
      cards.forEach(function (c) {
        var ok = f === 'all' || c.dataset.status === f; c.hidden = !ok; if (ok) shown++;
      });
      if (cards.length) none.hidden = shown > 0;
    });
  });
  document.querySelectorAll('.ord-copy').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(b.dataset.copy).then(function () {
        var i = b.querySelector('i'); i.className = 'bi bi-check2'; b.classList.add('done');
        setTimeout(function () { i.className = 'bi bi-clipboard'; b.classList.remove('done'); }, 1400);
      });
    });
  });

  function fmt(sec) {
    var h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60);
    return h + ' jam ' + m + ' menit';
  }
  document.querySelectorAll('.ord-run[data-start]').forEach(function (el) {
    var start = +el.dataset.start, server = +el.dataset.server, span = el.querySelector('.ord-elapsed');
    if (!start || !span) return;
    var offset = server * 1000 - Date.now();
    function tick() { span.textContent = fmt(Math.max(0, Math.floor((Date.now() + offset) / 1000 - start))); }
    tick();
    setInterval(tick, 10000);
  });
})();
</script>
@endpush
