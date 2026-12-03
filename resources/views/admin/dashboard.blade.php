@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-3">
<div class="col-6 col-xl-3"><div class="stat-card"><div class="sc-body"><i class="bi bi-controller sc-ico"></i><div class="sc-num">{{ $totalGames }}</div><span class="sc-lbl">Game</span></div><a class="sc-foot" href="{{ route('admin.games.index') }}">Daftar Game<i class="bi bi-arrow-right"></i></a></div></div>
<div class="col-6 col-xl-3"><div class="stat-card alt"><div class="sc-body"><i class="bi bi-tags sc-ico"></i><div class="sc-num">{{ $totalServices }}</div><span class="sc-lbl">Layanan</span></div><a class="sc-foot" href="{{ route('admin.services.index') }}">Layanan<i class="bi bi-arrow-right"></i></a></div></div>
<div class="col-6 col-xl-3"><div class="stat-card"><div class="sc-body"><i class="bi bi-hourglass-split sc-ico"></i><div class="sc-num">{{ $activeOrders }}</div><span class="sc-lbl">Pesanan aktif</span></div><a class="sc-foot" href="{{ route('admin.orders.index') }}">Pesanan<i class="bi bi-arrow-right"></i></a></div></div>
<div class="col-6 col-xl-3"><div class="stat-card alt"><div class="sc-body"><i class="bi bi-check2-circle sc-ico"></i><div class="sc-num">{{ $finishedOrders }}</div><span class="sc-lbl">Pesanan selesai</span></div><a class="sc-foot" href="{{ route('admin.orders.index') }}">Riwayat<i class="bi bi-arrow-right"></i></a></div></div>
</div>

<div class="row g-3 mb-3">
<div class="col-xl-8"><div class="welcome">
<h2>Halo, {{ auth()->user()->name }}</h2>
<p>Ada {{ $activeOrders }} pesanan aktif yang perlu dipantau. Perbarui status pesanan atau atur pricelist dari sini.</p>
<div class="acts"><a href="{{ route('admin.orders.index') }}" class="btn btn-cta">Kelola pesanan</a><a href="{{ route('admin.services.index') }}" class="btn btn-gold">Atur pricelist</a></div>
</div></div>
<div class="col-xl-4"><div class="promo">
<div class="pr-top"><b>{{ $activeOrders }}</b><span>pesanan sedang berjalan</span></div>
<div class="pr-body"><h5>Tambah game atau layanan baru agar pelanggan punya lebih banyak pilihan.</h5><a href="{{ route('admin.games.index') }}" class="btn btn-gold">Tambah game</a></div>
</div></div>
</div>

<div class="glass p-3 table-responsive"><div class="d-flex justify-content-between align-items-center mb-2 px-2"><h5 class="mb-0">Pesanan Terbaru</h5><a href="{{ route('admin.orders.index') }}" class="gold small fw-semibold">Lihat semua</a></div>
<table class="table align-middle mb-0"><thead><tr><th>ID</th><th>Customer</th><th>Layanan</th><th>Status</th></tr></thead><tbody>
@forelse($latestOrders as $o)
@php
    $badge = ['expired' => ['Kedaluwarsa', 'bg-secondary'], 'proses' => ['Proses', 'b-proses'], 'selesai' => ['Selesai', 'b-selesai'], 'unpaid' => ['Pending', 'b-pending']][$o->effective_status];
@endphp
<tr><td>{{ $o->invoice }}</td><td>{{ $o->user->name }}</td>
<td>{{ $o->items->first()->nama_layanan ?? '-' }}@if($o->items->count() > 1) <span class="muted">+{{ $o->items->count() - 1 }}</span>@endif</td>
<td><span class="badge {{ $badge[1] }}">{{ $badge[0] }}</span></td></tr>
@empty
<tr><td colspan="4" class="text-center muted py-4">Belum ada pesanan.</td></tr>
@endforelse
</tbody></table></div>
@endsection
