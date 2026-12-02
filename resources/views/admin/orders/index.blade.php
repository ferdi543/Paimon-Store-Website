@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="ph"><div><h2>Kelola Pesanan</h2><p>Pantau dan ubah status pesanan pelanggan.</p></div></div>
<form method="GET" action="{{ route('admin.orders.index') }}" class="tools"><div class="search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari ID, customer, atau game" aria-label="Cari"></div></form>

<div class="glass p-3 table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>ID</th><th>Customer</th><th>Game</th><th>Akun</th><th>Layanan</th><th>Status</th></tr></thead><tbody>
@forelse($orders as $o)
<tr><td>{{ $o->invoice }}</td><td>{{ $o->user->name }}</td><td>{{ $o->game->nama_game }}</td><td>{{ $o->account_email }}</td>
<td>@foreach($o->items as $i){{ $i->nama_layanan }} &times;{{ $i->qty }}@if(!$loop->last)<br>@endif @endforeach</td>
<td><form action="{{ route('admin.orders.update', $o->id) }}" method="POST">@csrf @method('PATCH')
<select name="status" class="form-select form-select-sm" aria-label="Status pesanan" onchange="this.form.submit()">
@foreach(['unpaid' => 'Pending', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $val => $label)<option value="{{ $val }}" @selected($o->status === $val)>{{ $label }}</option>@endforeach
</select></form>
@if($o->effective_status === 'expired')<span class="badge bg-secondary mt-1">Kedaluwarsa</span>@endif</td></tr>
@empty
<tr><td colspan="6" class="text-center muted py-4">Tidak ada pesanan yang cocok.</td></tr>
@endforelse
</tbody></table></div>
@endsection
