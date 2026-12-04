<nav class="navbar navbar-expand-lg fixed-top d-print-none"><div class="container">
<a class="navbar-brand brand" href="{{ route('home') }}"><i class="bi bi-stars"></i>PAIMON STORE</a>
<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nv" aria-label="Menu"><i class="bi bi-list text-white fs-2"></i></button>
<div class="collapse navbar-collapse" id="nv"><ul class="navbar-nav mx-auto">
<li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" data-spy="home" href="{{ route('home') }}">Beranda</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('games.show') ? 'active' : '' }}" data-spy="games" href="{{ route('home') }}#games">Layanan</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('status.*') ? 'active' : '' }}" href="{{ route('status.index') }}">Proses Pesanan</a></li>
@auth
<li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">History</a></li>
@endauth
<li class="nav-item"><a class="nav-link" data-spy="contact" href="{{ route('home') }}#contact">Kontak</a></li></ul>
@guest
<a href="{{ route('login') }}" class="nav-link me-2">Login</a><a href="{{ route('register') }}" class="btn btn-cta">Sign Up</a>
@endguest
@auth
@if(auth()->user()->isAdmin())
<a href="{{ route('admin.dashboard') }}" class="nav-link me-2"><i class="bi bi-speedometer2 me-1"></i>Admin</a>
@endif
<form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
<button type="submit" class="btn btn-gold btn-sm">Logout</button></form>
@endauth
</div></div></nav>
@if(request()->routeIs('home'))
<script>
/* Scroll-spy: tandai menu aktif sesuai bagian halaman beranda yang sedang terlihat */
document.addEventListener('DOMContentLoaded',function(){
  var L={};document.querySelectorAll('[data-spy]').forEach(function(a){L[a.dataset.spy]=a});
  function update(){
    var y=window.scrollY+110,g=document.getElementById('games'),c=document.getElementById('contact'),cur='home';
    if(g&&g.offsetTop<=y)cur='games';
    if(c&&(c.offsetTop<=y||window.innerHeight+window.scrollY>=document.documentElement.scrollHeight-4))cur='contact';
    Object.keys(L).forEach(function(k){L[k].classList.toggle('active',k===cur)});
  }
  window.addEventListener('scroll',update,{passive:true});window.addEventListener('hashchange',update);update();
});
</script>
@endif