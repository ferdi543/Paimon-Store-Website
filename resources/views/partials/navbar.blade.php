<nav class="navbar navbar-expand-lg fixed-top d-print-none"><div class="container">
<a class="navbar-brand brand" href="{{ route('home') }}"><i class="bi bi-stars"></i>PAIMON STORE</a>
<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nv" aria-label="Menu"><i class="bi bi-list text-white fs-2"></i></button>
<div class="collapse navbar-collapse" id="nv"><ul class="navbar-nav mx-auto">
<li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('home') }}#games">Layanan</a></li>
@auth
<li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">History</a></li>
@endauth
<li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Kontak</a></li></ul>
@guest
<a href="{{ route('login') }}" class="nav-link me-2">Login</a><a href="{{ route('register') }}" class="btn btn-cta">Sign Up</a>
@endguest
@auth
@if(auth()->user()->isAdmin())
<a href="{{ route('admin.dashboard') }}" class="nav-link me-2"><i class="bi bi-speedometer2 me-1"></i>Admin</a>
@endif
<span class="muted small me-3">{{ auth()->user()->name }}</span>
<form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
<button type="submit" class="btn btn-gold btn-sm">Logout</button></form>
@endauth
</div></div></nav>
