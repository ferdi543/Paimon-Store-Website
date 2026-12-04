<section>
    <h5 class="mb-1">Ubah Password</h5>
    <p class="muted small mb-4">Gunakan password yang panjang dan acak agar akunmu tetap aman.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">Password Saat Ini</label>
            <input type="password" id="update_password_current_password" name="current_password"
                   class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
            @foreach($errors->updatePassword->get('current_password') as $message)
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label">Password Baru</label>
            <input type="password" id="update_password_password" name="password"
                   class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
            @foreach($errors->updatePassword->get('password') as $message)
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" id="update_password_password_confirmation" name="password_confirmation"
                   class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">
            @foreach($errors->updatePassword->get('password_confirmation') as $message)
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-cta"><i class="bi bi-key me-1"></i>Simpan Password</button>
    </form>
</section>
