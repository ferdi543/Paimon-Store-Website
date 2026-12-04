<section>
    <h5 class="mb-1">Informasi Profil</h5>
    <p class="muted small mb-4">Perbarui nama dan alamat email akunmu.</p>

    {{-- Form terpisah untuk kirim ulang email verifikasi (dipanggil lewat atribut form="send-verification") --}}
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                   class="form-control @error('email') is-invalid @enderror" required autocomplete="username">
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="small mt-2">
                    Email kamu belum diverifikasi.
                    <button type="submit" form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">Kirim ulang email verifikasi</button>
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-cta"><i class="bi bi-check2 me-1"></i>Simpan</button>
    </form>
</section>
