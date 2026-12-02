@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
@php
    $kategoris = config('paimon.kategori');
    $totalAll  = $games->sum('services_count');
@endphp
<div class="ph"><div><h2>Layanan</h2><p>Atur layanan joki, kategori, dan harganya.</p></div><button type="button" class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#sm">Tambah Layanan</button></div>

<div class="gtabs">
@foreach($games as $g)
<a class="gtab {{ (string) request('game') === (string) $g->id ? 'active' : '' }}" href="{{ route('admin.services.index', array_filter(['game' => $g->id, 'q' => request('q'), 'kategori' => request('kategori')])) }}">{{ $g->nama_game }}<span>{{ $g->services_count }}</span></a>
@endforeach
<a class="gtab {{ request('game') ? '' : 'active' }}" href="{{ route('admin.services.index', array_filter(['q' => request('q'), 'kategori' => request('kategori')])) }}">Semua<span>{{ $totalAll }}</span></a>
</div>

<form method="GET" action="{{ route('admin.services.index') }}" class="tools">
@if(request('game'))<input type="hidden" name="game" value="{{ request('game') }}">@endif
<div class="search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari layanan" aria-label="Cari"></div>
<select name="kategori" class="form-select" aria-label="Filter kategori" onchange="this.form.submit()"><option value="">Semua kategori</option>@foreach($kategoris as $k)<option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach</select>
</form>

<div class="glass p-3 table-responsive"><table class="table align-middle mb-0"><thead><tr>@unless(request('game'))<th>Game</th>@endunless<th>Kategori</th><th>Layanan</th><th>Harga</th><th>Estimasi</th><th></th></tr></thead><tbody>
@forelse($services as $s)
<tr>@unless(request('game'))<td>{{ $s->game->nama_game }}</td>@endunless
<td><span class="badge b-proses">{{ $s->kategori }}</span></td><td>{{ $s->nama_layanan }}</td><td class="gold">Rp {{ number_format($s->harga, 0, ',', '.') }}</td><td>{{ $s->estimasi_hari }} hari</td>
<td class="text-end text-nowrap"><button type="button" class="btn btn-gold btn-sm" data-bs-toggle="modal" data-bs-target="#sm" data-id="{{ $s->id }}" data-game_id="{{ $s->game_id }}" data-kategori="{{ $s->kategori }}" data-nama_layanan="{{ $s->nama_layanan }}" data-harga="{{ $s->harga }}" data-estimasi_hari="{{ $s->estimasi_hari }}">Edit</button>
<form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Hapus layanan ini?')">Hapus</button></form></td></tr>
@empty
<tr><td colspan="6" class="text-center muted py-4">Tidak ada data yang cocok.</td></tr>
@endforelse
</tbody></table></div>
@endsection

@push('modals')
<div class="modal fade crud-modal" id="sm" tabindex="-1"
     data-store-url="{{ route('admin.services.store') }}"
     data-update-tpl="{{ route('admin.services.update', ':id') }}"
     data-title-new="Tambah Layanan" data-title-edit="Edit Layanan"
     data-reopen="{{ $errors->any() ? 1 : 0 }}">
<div class="modal-dialog modal-dialog-centered"><form class="modal-content" action="{{ route('admin.services.store') }}" method="POST">
@csrf
<input type="hidden" name="_method" value="PUT" disabled>
<input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}">
<div class="modal-header border-0"><h5 class="modal-title">Tambah Layanan</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
<div class="modal-body">
<div class="mb-3"><label class="form-label" for="game_id">Game</label><select id="game_id" name="game_id" class="form-select @error('game_id') is-invalid @enderror">@foreach($games as $g)<option value="{{ $g->id }}" @selected((string) old('game_id') === (string) $g->id)>{{ $g->nama_game }}</option>@endforeach</select>@error('game_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="kategori">Kategori</label><select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">@foreach($kategoris as $k)<option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>@endforeach</select>@error('kategori')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="nama_layanan">Nama Layanan</label><input id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" class="form-control @error('nama_layanan') is-invalid @enderror">@error('nama_layanan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="row g-3"><div class="col"><label class="form-label" for="harga">Harga</label><input id="harga" type="number" min="0" name="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror">@error('harga')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col"><label class="form-label" for="estimasi_hari">Estimasi (hari)</label><input id="estimasi_hari" type="number" min="1" name="estimasi_hari" value="{{ old('estimasi_hari') }}" class="form-control @error('estimasi_hari') is-invalid @enderror">@error('estimasi_hari')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div></div>
</div>
<div class="modal-footer border-0"><button type="submit" class="btn btn-cta">Simpan</button></div></form></div></div>
@endpush
