@php

    $statusMessages = [
        'profile-updated'        => 'Profil berhasil diperbarui.',
        'password-updated'       => 'Password berhasil diperbarui.',
        'verification-link-sent' => 'Link verifikasi baru sudah dikirim ke email kamu.',
    ];
    $status = session('status');
    $successMessage = session('success') ?? ($statusMessages[$status] ?? $status);
@endphp
@if($successMessage || session('warning') || session('error'))
<div class="flash-wrap d-print-none">
    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $successMessage }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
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
