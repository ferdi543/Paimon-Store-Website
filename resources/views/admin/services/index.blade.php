@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
@php
    $totalAll = $games->sum('services_count');
    $keep = fn (array $extra = []) => array_filter(
        array_merge(['game' => request('game'), 'q' => request('q'), 'kategori' => request('kategori')], $extra),
        fn ($v) => $v !== null && $v !== ''
    );
    $byGame = $services->groupBy('game_id');
    $catError = $errors->has('nama') || $errors->has('edit_nama');
@endphp
<div class="ph d-flex justify-content-between align-items-center flex-wrap gap-2"><p class="muted">Atur layanan joki, kategori, dan harganya. Menampilkan {{ $services->count() }} dari {{ $totalAll }} layanan.</p><button type="button" class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#sm"><i class="bi bi-plus-lg me-1"></i>Tambah Layanan / Kategori</button></div>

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
@foreach($categories as $c)
<a class="k-{{ $c->slug }} {{ request('kategori') === $c->nama ? 'on' : '' }}" href="{{ route('admin.services.index', $keep(['kategori' => $c->nama])) }}"><i class="kdot"></i>{{ $c->nama }}</a>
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
<div class="sv-name">@if($s->gambar_url)<img class="sv-img" src="{{ $s->gambar_url }}" alt="">@endif<h6>{{ $s->nama_layanan }}</h6></div>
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
     data-title-new="Tambah Layanan / Kategori" data-title-edit="Edit Layanan"
     data-reopen="{{ $errors->any() ? 1 : 0 }}"
     data-reopen-tab="{{ $catError ? 'kategori' : 'layanan' }}">
<div class="modal-dialog modal-dialog-centered"><div class="modal-content">
<div class="modal-header border-0 pb-2"><h5 class="modal-title">Tambah Layanan / Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
<div class="modal-body pt-0">
<ul class="nav crud-tabs mb-3" role="tablist">
<li class="nav-item flex-fill"><button type="button" class="nav-link active w-100" data-crud-tab="layanan" data-bs-toggle="tab" data-bs-target="#paneLayanan" role="tab">Layanan</button></li>
<li class="nav-item flex-fill"><button type="button" class="nav-link w-100" data-crud-tab="kategori" data-bs-toggle="tab" data-bs-target="#paneKategori" role="tab">Kategori <span>{{ $categories->count() }}</span></button></li>
</ul>
<div class="tab-content">
<div class="tab-pane fade show active" id="paneLayanan" role="tabpanel">
<form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<input type="hidden" name="_method" value="PUT" disabled>
<input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}">
<div class="mb-3"><label class="form-label" for="game_id">Game</label><select id="game_id" name="game_id" class="form-select @error('game_id') is-invalid @enderror">@foreach($games as $g)<option value="{{ $g->id }}" @selected((string) old('game_id') === (string) $g->id)>{{ $g->nama_game }}</option>@endforeach</select>@error('game_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="kategori">Kategori</label><select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">@foreach($categories as $c)<option value="{{ $c->nama }}" @selected(old('kategori') === $c->nama)>{{ $c->nama }}</option>@endforeach</select>@error('kategori')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="nama_layanan">Nama Layanan</label><input id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" class="form-control @error('nama_layanan') is-invalid @enderror">@error('nama_layanan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="row g-3 mb-3"><div class="col"><label class="form-label" for="harga">Harga</label><input id="harga" type="number" min="0" name="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror">@error('harga')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col"><label class="form-label" for="estimasi_hari">Estimasi (hari)</label><input id="estimasi_hari" type="number" min="1" name="estimasi_hari" value="{{ old('estimasi_hari') }}" class="form-control @error('estimasi_hari') is-invalid @enderror">@error('estimasi_hari')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div></div>
<div class="mb-3"><label class="form-label" for="gambar">Foto (opsional)</label><input id="gambar" type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror"><div class="muted small mt-1">Mis. foto region/paket. Saat edit, kosongkan jika foto tidak diganti. Tanpa foto, dipakai gambar game.</div>@error('gambar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="d-flex justify-content-end"><button type="submit" class="btn btn-cta">Simpan Layanan</button></div>
</form>
</div>

<div class="tab-pane fade" id="paneKategori" role="tabpanel">
<form action="{{ route('admin.categories.store') }}" method="POST" class="mb-3">
@csrf
<label class="form-label" for="nama_kategori">Kategori Baru</label>
<div class="input-group">
<input id="nama_kategori" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Mis. Quest, Build Karakter">
<button type="submit" class="btn btn-cta"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
</div>
@error('nama')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</form>

@error('edit_nama')<div class="alert alert-danger py-2 small mb-2">{{ $message }}</div>@enderror
<div class="cat-list">
@forelse($categories as $c)
<div class="cat-item k-{{ $c->slug }}">
<form action="{{ route('admin.categories.update', $c->id) }}" method="POST" class="cat-edit">
@csrf @method('PUT')
<i class="kdot"></i>
<input type="text" name="edit_nama" value="{{ $c->nama }}" class="form-control form-control-sm" aria-label="Nama kategori {{ $c->nama }}" required>
<span class="cat-cnt">{{ $c->services_count }}</span>
<button type="submit" class="btn btn-gold btn-sm" title="Simpan nama"><i class="bi bi-check-lg"></i></button>
</form>
<form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" class="d-inline">
@csrf @method('DELETE')
<button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus kategori {{ $c->nama }}" onclick="return confirm('Hapus kategori {{ $c->nama }}?')"><i class="bi bi-trash"></i></button>
</form>
</div>
@empty
<p class="muted small text-center mb-0">Belum ada kategori.</p>
@endforelse
</div>
</div>
</div>
</div>
</div></div></div>
@endpush
