@extends('layouts.admin')

@section('title', 'Daftar Game')

@section('content')
<div class="ph"><div><h2>Daftar Game</h2><p>Game yang tersedia untuk dipesan di toko.</p></div><button type="button" class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#gm">Tambah Game</button></div>
<form method="GET" action="{{ route('admin.games.index') }}" class="tools"><div class="search"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari game" aria-label="Cari"></div></form>

<div class="glass p-3 table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Nama</th><th>Developer</th><th>Deskripsi</th><th>Gambar</th><th></th></tr></thead><tbody>
@forelse($games as $g)
<tr><td>{{ $g->nama_game }}</td><td>{{ $g->developer ?: '-' }}</td><td>{{ $g->deskripsi }}</td><td>{{ $g->gambar ? basename($g->gambar) : '-' }}</td>
<td class="text-end text-nowrap"><button type="button" class="btn btn-gold btn-sm" data-bs-toggle="modal" data-bs-target="#gm" data-id="{{ $g->id }}" data-nama_game="{{ $g->nama_game }}" data-developer="{{ $g->developer }}" data-deskripsi="{{ $g->deskripsi }}">Edit</button>
<form action="{{ route('admin.games.destroy', $g->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Hapus game ini? Semua layanannya ikut terhapus.')">Hapus</button></form></td></tr>
@empty
<tr><td colspan="5" class="text-center muted py-4">Belum ada game.</td></tr>
@endforelse
</tbody></table></div>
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
