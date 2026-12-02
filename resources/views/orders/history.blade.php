@extends('layouts.store')

@section('title', 'Riwayat Pesanan | Paimon Store')

@section('content')
<main class="container" style="padding:7rem 0 3rem"><h2 class="mb-4">Riwayat Pesanan</h2>
@if($orders->isEmpty())
<div class="glass p-5 text-center"><i class="bi bi-receipt fs-1 gold"></i><h5 class="mt-3">Belum ada pesanan</h5><p class="muted">Riwayat akan muncul setelah kamu membuat pesanan.</p><a href="{{ route('home') }}#games" class="btn btn-cta">Pilih Game</a></div>
@else
<div class="glass p-3 table-responsive"><table class="table align-middle mb-0"><thead><tr><th>ID</th><th>Game</th><th>Layanan</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($orders as $o)
@php
    $st = $o->effective_status; // unpaid | proses | selesai | expired
    $badge = ['expired' => ['Kedaluwarsa', 'bg-secondary'], 'proses' => ['Proses', 'b-proses'], 'selesai' => ['Selesai', 'b-selesai'], 'unpaid' => ['Pending', 'b-pending']][$st];
    $first = $o->items->first();
@endphp
<tr>
<td>{{ $o->invoice }}</td>
<td>{{ $o->game->nama_game }}</td>
<td>{{ $first->nama_layanan ?? '-' }}@if($o->items->count() > 1) <span class="muted">+{{ $o->items->count() - 1 }} layanan lain</span>@endif</td>
<td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
<td><span class="badge {{ $badge[1] }}">{{ $badge[0] }}</span></td>
<td class="text-end">
@if($st === 'selesai')
<a href="{{ route('orders.receipt', $o->invoice) }}" class="btn btn-gold btn-sm">Lihat E-Receipt</a>
@else
<a href="{{ route('orders.show', $o->invoice) }}" class="btn btn-cta btn-sm">{{ $st === 'unpaid' ? 'Bayar' : 'Lihat Status' }}</a>
@endif
</td></tr>
@endforeach
</tbody></table></div>
@endif
</main>
@endsection
