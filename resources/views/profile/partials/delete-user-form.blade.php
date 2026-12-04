<section>
    <h5 class="mb-1">Hapus Akun</h5>
    <p class="muted small mb-3">Setelah akun dihapus, seluruh data dan pesanan milikmu akan terhapus permanen. Simpan dulu data yang masih kamu butuhkan.</p>

    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
        <i class="bi bi-trash me-1"></i>Hapus Akun
    </button>

    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirm-user-deletion-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content">
                @csrf
                @method('DELETE')

                <div class="modal-header border-0">
                    <h5 class="modal-title" id="confirm-user-deletion-label">Yakin ingin menghapus akun?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="muted small">Akun dan semua datanya akan dihapus permanen. Masukkan password untuk mengonfirmasi.</p>
                    <label for="delete_password" class="visually-hidden">Password</label>
                    <input type="password" id="delete_password" name="password" placeholder="Password"
                           class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif">
                    @foreach($errors->userDeletion->get('password') as $message)
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @endforeach
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-gold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- Jika validasi password gagal, buka lagi modalnya agar pesan error terlihat --}}
@if($errors->userDeletion->isNotEmpty())
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('confirm-user-deletion')).show();
        });
    </script>
    @endpush
@endif
