@extends('layouts.store')

@section('title', 'E-Receipt '.$order->invoice.' | Paimon Store')

@section('content')
@php
    $badge = [
        'expired' => ['Kedaluwarsa', 'bg-secondary'],
        'unpaid' => ['Pending', 'b-pending'],
        'paid' => ['Pembayaran Berhasil', 'b-selesai'],
        'antrian' => ['Dalam Antrian', 'b-proses'],
        'dikerjakan' => ['Dikerjakan', 'b-proses'],
        'selesai' => ['Selesai', 'b-selesai'],
    ][$order->effective_status] ?? ['Lunas', 'b-selesai'];
@endphp
<main class="container" style="padding:7rem 0 3rem;max-width:560px"><div class="glass p-4 p-md-5">
<div class="text-center mb-4"><div class="brand fs-4 gold">PAIMON STORE</div><small class="muted">E-Receipt</small></div>
<table class="table mb-4"><tbody>
<tr><td class="muted">ID Transaksi</td><td class="text-end">{{ $order->invoice }}</td></tr>
<tr><td class="muted">Tanggal</td><td class="text-end">{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
<tr><td class="muted">Akun</td><td class="text-end">{{ $order->account_email }}</td></tr>
<tr><td class="muted">Server</td><td class="text-end">{{ $order->server }}</td></tr>
<tr><td class="muted">Game</td><td class="text-end">{{ $order->game->nama_game }}</td></tr>
<tr><td class="muted">Layanan</td><td class="text-end">@foreach($order->items as $i){{ $i->nama_layanan }} &times;{{ $i->qty }}@if(!$loop->last)<br>@endif @endforeach</td></tr>
<tr><td class="muted">Metode Bayar</td><td class="text-end">{{ $order->metode_bayar }}</td></tr>
<tr><td class="muted">Status</td><td class="text-end"><span class="badge {{ $badge[1] }}">{{ $badge[0] }}</span></td></tr>
<tr><td><strong>Total</strong></td><td class="text-end gold fs-5">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
</tbody></table>
<div class="d-flex gap-2 d-print-none"><button type="button" onclick="window.print()" class="btn btn-cta flex-fill"><i class="bi bi-printer me-2"></i>Cetak / Simpan PDF</button><a href="{{ route('orders.index') }}" class="btn btn-gold">Kembali</a></div>
</div></main>
@endsection
