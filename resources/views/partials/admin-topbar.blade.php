<header class="topbar d-print-none">
<button type="button" class="top-burger" data-side-toggle aria-label="Buka menu"><i class="bi bi-list"></i></button>
<div class="top-title">
<h1>@yield('title', 'Admin')</h1>
<nav class="crumb" aria-label="breadcrumb"><a href="{{ route('admin.dashboard') }}">Admin</a><span>/</span>@yield('title', 'Admin')</nav>
</div>
<div class="top-right">
<a href="{{ route('home') }}" class="btn btn-cta btn-sm top-cta"><i class="bi bi-shop me-1"></i>Lihat toko</a>
<div class="top-user">
<span class="av">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
<span class="nm"><b>{{ auth()->user()->name }}</b><small>Pengelola toko</small></span>
</div>
</div>
</header>
