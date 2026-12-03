@extends('layouts.admin')

@section('title', 'Daftar Game')

@section('content')
<div class="ph d-flex justify-content-between align-items-center flex-wrap gap-2"><p class="muted">{{ $games->count() }} game tersedia untuk dipesan di toko.</p><button type="button" class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#gm"><i class="bi bi-plus-lg me-1"></i>Tambah Game</button></div>
<form method="GET" action="{{ route('admin.games.index') }}" class="tools"><div class="search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama game atau developer" aria-label="Cari"></div></form>

<div class="gm-grid">
@foreach($games as $g)
<article class="gcard">
<div class="gcard-cover">
@include('partials.game-art', ['game' => $g, 'base' => 'gcover'])
<span class="gcard-pill"><i class="bi bi-tags"></i>{{ $g->services_count }} layanan</span>
</div>
<div class="gcard-body">
<h5>{{ $g->nama_game }}</h5>
<small class="muted">{{ $g->developer ?: 'Developer belum diisi' }}</small>
<p>{{ $g->deskripsi }}</p>
@if($g->services_min_harga)<div class="gcard-price">Mulai <b>Rp {{ number_format($g->services_min_harga, 0, ',', '.') }}</b></div>@endif
</div>
<div class="gcard-foot">
<a class="gcard-link" href="{{ route('admin.services.index', ['game' => $g->id]) }}">Lihat layanan</a>
<div class="text-nowrap">
<button type="button" class="btn btn-gold btn-sm" data-bs-toggle="modal" data-bs-target="#gm" data-id="{{ $g->id }}" data-nama_game="{{ $g->nama_game }}" data-developer="{{ $g->developer }}" data-deskripsi="{{ $g->deskripsi }}"><i class="bi bi-pencil me-1"></i>Edit</button>
<form action="{{ route('admin.games.destroy', $g->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus {{ $g->nama_game }}" onclick="return confirm('Hapus game ini? Semua layanannya ikut terhapus.')"><i class="bi bi-trash"></i></button></form>
</div>
</div>
</article>
@endforeach
<button type="button" class="gcard gcard-add" data-bs-toggle="modal" data-bs-target="#gm"><i class="bi bi-plus-circle"></i><span>{{ request('q') && $games->isEmpty() ? 'Game tidak ditemukan. Tambah game baru' : 'Tambah game baru' }}</span></button>
</div>
@endsection

@push('modals')
<div class="modal fade crud-modal" id="gm" tabindex="-1"
     data-store-url="{{ route('admin.games.store') }}"
     data-update-tpl="{{ route('admin.games.update', ':id') }}"
     data-title-new="Tambah Game" data-title-edit="Edit Game"
     data-reopen="{{ $errors->any() ? 1 : 0 }}">
<div class="modal-dialog modal-dialog-centered"><form class="modal-content" action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<input type="hidden" name="_method" value="PUT" disabled>
<input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}">
<div class="modal-header border-0"><h5 class="modal-title">Tambah Game</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
<div class="modal-body">
<div class="mb-3"><label class="form-label" for="nama_game">Nama Game</label><input id="nama_game" name="nama_game" value="{{ old('nama_game') }}" class="form-control @error('nama_game') is-invalid @enderror">@error('nama_game')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="developer">Developer</label><input id="developer" name="developer" value="{{ old('developer') }}" class="form-control @error('developer') is-invalid @enderror">@error('developer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>@error('deskripsi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div><label class="form-label" for="gambar">Gambar</label><input id="gambar" type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror"><div class="muted small mt-1">Kosongkan saat edit jika gambar tidak diganti.</div>@error('gambar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
</div>
<div class="modal-footer border-0"><button type="submit" class="btn btn-cta">Simpan</button></div></form></div></div>
@endpush
