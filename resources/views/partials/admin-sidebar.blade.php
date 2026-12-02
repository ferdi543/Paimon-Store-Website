<aside class="side"><div class="brand fs-5 mb-4">PAIMON ADMIN</div>
<a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
<a class="{{ request()->routeIs('admin.games.*') ? 'active' : '' }}" href="{{ route('admin.games.index') }}"><i class="bi bi-controller me-2"></i>Daftar Game</a>
<a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}"><i class="bi bi-tags me-2"></i>Layanan</a>
<a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt me-2"></i>Pesanan</a>
<div class="side-foot"><div class="side-user"><span class="av">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><div><b>{{ auth()->user()->name }}</b><small>Pengelola toko</small></div></div>
<a href="{{ route('home') }}"><i class="bi bi-box-arrow-left"></i>Ke Website</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="slink"><i class="bi bi-power me-2"></i>Logout</button></form></div></aside>
