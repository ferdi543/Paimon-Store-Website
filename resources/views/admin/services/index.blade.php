@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
@php
    $kategoris = config('paimon.kategori');
    $totalAll  = $games->sum('services_count');
    $keep = fn (array $extra = []) => array_filter(
        array_merge(['game' => request('game'), 'q' => request('q'), 'kategori' => request('kategori')], $extra),
        fn ($v) => $v !== null && $v !== ''
    );
    $byGame = $services->groupBy('game_id');
@endphp
<div class="ph d-flex justify-content-between align-items-center flex-wrap gap-2"><p class="muted">Atur layanan joki, kategori, dan harganya. Menampilkan {{ $services->count() }} dari {{ $totalAll }} layanan.</p><button type="button" class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#sm"><i class="bi bi-plus-lg me-1"></i>Tambah Layanan</button></div>

<div class="gtabs">
<a class="gtab {{ request('game') ? '' : 'active' }}" href="{{ route('admin.services.index', $keep(['game' => null])) }}">Semua<span>{{ $totalAll }}</span></a>
@foreach($games as $g)
<a class="gtab {{ (string) request('game') === (string) $g->id ? 'active' : '' }}" href="{{ route('admin.services.index', $keep(['game' => $g->id])) }}">@include('partials.game-art', ['game' => $g, 'base' => 'gthumb']){{ $g->nama_game }}<span>{{ $g->services_count }}</span></a>
@endforeach
</div>

<form method="GET" action="{{ route('admin.services.index') }}" class="tools">
@if(request('game'))<input type="hidden" name="game" value="{{ request('game') }}">@endif
@if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
<div class="search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama layanan" aria-label="Cari"></div>
</form>

<div class="kpills" aria-label="Filter kategori">
<a class="{{ request('kategori') ? '' : 'on' }}" href="{{ route('admin.services.index', $keep(['kategori' => null])) }}">Semua kategori</a>
@foreach($kategoris as $k)
<a class="k-{{ Str::slug($k) }} {{ request('kategori') === $k ? 'on' : '' }}" href="{{ route('admin.services.index', $keep(['kategori' => $k])) }}"><i class="kdot"></i>{{ $k }}</a>
@endforeach
</div>

@forelse($byGame as $items)
@php $g = $items->first()->game; @endphp
<section class="sv-sec">
<header class="sv-head">@include('partials.game-art', ['game' => $g, 'base' => 'gthumb'])<h5>{{ $g->nama_game }}</h5><span>{{ $items->count() }} layanan</span></header>
<div class="sv-grid">
@foreach($items as $s)
<article class="sv-card k-{{ Str::slug($s->kategori) }}">
<div class="sv-top"><span class="sv-kat"><i class="kdot"></i>{{ $s->kategori }}</span><span class="sv-est"><i class="bi bi-clock"></i>{{ $s->estimasi_hari }} hari</span></div>
<h6>{{ $s->nama_layanan }}</h6>
<div class="sv-bottom"><b>Rp {{ number_format($s->harga, 0, ',', '.') }}</b>
<div class="text-nowrap"><button type="button" class="btn btn-gold btn-sm" data-bs-toggle="modal" data-bs-target="#sm" data-id="{{ $s->id }}" data-game_id="{{ $s->game_id }}" data-kategori="{{ $s->kategori }}" data-nama_layanan="{{ $s->nama_layanan }}" data-harga="{{ $s->harga }}" data-estimasi_hari="{{ $s->estimasi_hari }}"><i class="bi bi-pencil me-1"></i>Edit</button>
<form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus {{ $s->nama_layanan }}" onclick="return confirm('Hapus layanan ini?')"><i class="bi bi-trash"></i></button></form></div></div>
</article>
@endforeach
</div>
</section>
@empty
<div class="glass p-5 text-center"><i class="bi bi-inbox fs-1 gold"></i><p class="muted mt-2 mb-0">Tidak ada layanan yang cocok. Ubah filter atau tambah layanan baru.</p></div>
@endforelse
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
