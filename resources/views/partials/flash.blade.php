{{-- Pesan sukses/gagal dari controller: return back()->with('success', '...') --}}
@if(session('success') || session('error') || session('status'))
<div class="flash-wrap d-print-none">
    @if(session('success') || session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') ?? session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
</div>
@endif
