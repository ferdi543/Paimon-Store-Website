<aside class="side" id="adminSide">
<a class="side-logo" href="{{ route('admin.dashboard') }}"><i class="bi bi-stars"></i><span>Admin <b>Panel</b></span></a>

<nav class="side-nav" aria-label="Menu admin">
<div class="side-group">Menu utama</div>
<a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>

<div class="side-group">Katalog</div>
<a class="{{ request()->routeIs('admin.games.*') ? 'active' : '' }}" href="{{ route('admin.games.index') }}"><i class="bi bi-controller"></i>Daftar Game</a>
<a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}"><i class="bi bi-tags"></i>Layanan</a>

<div class="side-group">Transaksi</div>
<a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i>Pesanan</a>

<div class="side-group">Lainnya</div>
<a href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right"></i>Lihat website</a>
</nav>

<form method="POST" action="{{ route('logout') }}" class="side-out">@csrf<button type="submit"><i class="bi bi-power"></i>Keluar</button></form>
</aside>
