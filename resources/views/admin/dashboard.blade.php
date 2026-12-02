@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="ph"><div><h2>Dashboard</h2><p>Ringkasan toko hari ini.</p></div></div>
<div class="row g-3 mb-4">
<div class="col-6 col-xl-3"><div class="glass stat"><span class="ic"><i class="bi bi-controller"></i></span><div><small class="muted">Total Game</small><h3>{{ $totalGames }}</h3></div></div></div>
<div class="col-6 col-xl-3"><div class="glass stat blue"><span class="ic"><i class="bi bi-tags"></i></span><div><small class="muted">Total Layanan</small><h3>{{ $totalServices }}</h3></div></div></div>
<div class="col-6 col-xl-3"><div class="glass stat"><span class="ic"><i class="bi bi-hourglass-split"></i></span><div><small class="muted">Pesanan Aktif</small><h3>{{ $activeOrders }}</h3></div></div></div>
<div class="col-6 col-xl-3"><div class="glass stat blue"><span class="ic"><i class="bi bi-check2-circle"></i></span><div><small class="muted">Pesanan Selesai</small><h3>{{ $finishedOrders }}</h3></div></div></div></div>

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
