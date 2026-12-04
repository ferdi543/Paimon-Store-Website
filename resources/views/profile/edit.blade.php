@extends('layouts.store')

@section('title', 'Profil | Paimon Store')

@section('content')
<main class="container" style="padding:7rem 0 3rem;max-width:760px">
    <h2 class="mb-4">Profil Saya</h2>

    <div class="glass p-4 mb-4">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="glass p-4 mb-4">
        @include('profile.partials.update-password-form')
    </div>

    <div class="glass p-4 mb-4">
        @include('profile.partials.delete-user-form')
    </div>
</main>
@endsection
