@extends('layouts.store')

@section('title', 'Joki '.$game->nama_game.' | Paimon Store')

@section('content')
@php
    $services   = $game->services;
    $groups     = $services->groupBy('kategori');
    $methods    = config('paimon.payment_methods');
    $oldPay     = old('payment_method');
    // tab pembayaran yang aktif: tab yang berisi metode terpilih (jika ada), kalau tidak tab pertama
    $activeTab  = 0;
    foreach (array_values($methods) as $gi => $list) {
        foreach ($list as $m) { if ($m['name'] === $oldPay) { $activeTab = $gi; } }
    }
    $totalMethods = collect($methods)->flatten(1)->count();
    $money = fn ($n) => number_format($n, 0, ',', '.');
    $oldItems = old('items', []); // dipakai JS untuk memulihkan keranjang setelah validasi gagal
@endphp
<main class="gpage"><div class="container">
<div class="crumb mb-3"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a><i class="bi bi-chevron-right small"></i><a href="{{ route('home') }}#games">Semua Game</a><i class="bi bi-chevron-right small"></i><b>Joki {{ $game->nama_game }}</b></div>
<div class="ghead d-flex gap-4 flex-wrap align-items-center">
@include('partials.game-art', ['game' => $game, 'base' => 'gicon'])
<div class="flex-fill"><h1>Joki {{ $game->nama_game }}</h1>
@if($game->developer)<div class="gmeta mb-3">{{ $game->developer }}</div>@endif
@if($services->isNotEmpty())
<div class="gmeta mb-3"><i class="bi bi-tags"></i> <b>{{ $services->count() }}</b> layanan &nbsp;&bull;&nbsp; <i class="bi bi-lightning-charge-fill"></i> <b>~{{ $services->min('estimasi_hari') }}-{{ $services->max('estimasi_hari') }} hari</b> proses</div>
@endif
<div class="d-flex flex-wrap gap-2"><span class="pill"><i class="bi bi-headset"></i>CS 24/7</span><span class="pill"><i class="bi bi-lightning-charge"></i>Proses Cepat</span><span class="pill"><i class="bi bi-shield-check"></i>100% Aman</span></div></div></div></div>
<div class="stp"><div class="container"><ol class="stp-l"><li><a href="#s1"><div class="c">1</div><span class="t">Pilih Layanan</span></a></li><li><a href="#s2"><div class="c">2</div><span class="t">Data Akun</span></a></li><li><a href="#s3"><div class="c">3</div><span class="t">Pembayaran</span></a></li><li><a href="#s4"><div class="c">4</div><span class="t">Kontak</span></a></li></ol></div></div>

<div class="container pb-5 pt-4">
@if($errors->any())
<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>Pesanan belum bisa dibuat. Periksa kolom yang ditandai merah di bawah.</div>
@endif

@guest
<div class="glass p-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3"><div><b class="text-white">Login dulu untuk membuat pesanan.</b><div class="muted small">Pesanan dan riwayatmu tersimpan di akun.</div></div><div class="d-flex gap-2"><a href="{{ route('login') }}" class="btn btn-gold">Login</a><a href="{{ route('register') }}" class="btn btn-cta">Sign Up</a></div></div>
@endguest

<form id="orderForm" method="POST" action="{{ route('orders.store', $game->slug) }}" class="row g-4">
@csrf

<div class="col-lg-8">
<section class="sec" id="s1"><div class="sec-h"><span class="num">01</span><div><h3>Pilih Layanan</h3><p>Klik layanan untuk menambah ke keranjang. Bisa pilih lebih dari satu.</p></div></div>
@error('items')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
@forelse($groups as $kategori => $list)
<div class="cat" id="cat-{{ Str::slug($kategori) }}"><span>Joki {{ $game->nama_game }} - {{ $kategori }}</span></div>
<div class="row g-3">
@foreach($list as $s)
<div class="col-6 col-md-4"><button type="button" class="nom" data-id="{{ $s->id }}" data-name="{{ $s->nama_layanan }}" data-price="{{ $s->harga }}"><div class="in"><b>{{ $s->nama_layanan }}</b><span class="p">Rp {{ $money($s->harga) }}</span><small><i class="bi bi-cart-plus me-1"></i>Tambah ke keranjang</small></div><span class="qb"></span></button></div>
@endforeach
</div>
@empty
<div class="glass p-4 text-center muted">Belum ada layanan untuk game ini.</div>
@endforelse
</section>

<section class="sec" id="s2"><div class="sec-h"><span class="num">02</span><div><h3>Data Akun Game</h3><p>Data akun {{ $game->nama_game }}</p></div></div><div class="panel"><div class="row g-3">
<div class="col-md-6"><label class="lbl" for="login_via">Login via <i>&bull;</i></label>
<select id="login_via" name="login_via" class="form-select @error('login_via') is-invalid @enderror"><option value="">Pilih metode login</option>@foreach(config('paimon.login_via') as $opt)<option value="{{ $opt }}" @selected(old('login_via') === $opt)>{{ $opt }}</option>@endforeach</select>
@error('login_via')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="lbl" for="account_email">Email / Username <i>&bull;</i></label>
<input id="account_email" name="account_email" value="{{ old('account_email') }}" class="form-control @error('account_email') is-invalid @enderror" placeholder="Email / Username" autocomplete="off">
@error('account_email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="lbl" for="account_password">Password <i>&bull;</i></label>
<input id="account_password" type="password" name="account_password" class="form-control @error('account_password') is-invalid @enderror" placeholder="Password" autocomplete="new-password">
@error('account_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="lbl" for="server">Server <i>&bull;</i></label>
<select id="server" name="server" class="form-select @error('server') is-invalid @enderror"><option value="">Pilih server</option>@foreach(config('paimon.servers') as $opt)<option value="{{ $opt }}" @selected(old('server') === $opt)>{{ $opt }}</option>@endforeach</select>
@error('server')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-12"><label class="lbl" for="catatan">Catatan untuk penjoki</label>
<input id="catatan" name="catatan" value="{{ old('catatan') }}" class="form-control @error('catatan') is-invalid @enderror" placeholder="Karakter prioritas, jam login, dll.">
@error('catatan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
<div class="col-12"><button type="button" class="btn btn-gold w-100 text-start" data-bs-toggle="collapse" data-bs-target="#uid"><i class="bi bi-question-circle me-2"></i>Tidak tahu UID? Klik di sini</button><div class="collapse" id="uid"><div class="muted small p-3">Buka game, tekan foto profil di pojok kiri atas, lalu UID tertera di bawah nama.</div></div></div></div></div></section>

<section class="sec" id="s3"><div class="sec-h"><span class="num">03</span><div><h3>Pilih Metode Pembayaran</h3><p>{{ $totalMethods }} metode tersedia</p></div></div>
@error('payment_method')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
<ul class="nav pay-tabs mb-3">
@foreach(array_keys($methods) as $gi => $groupName)
<li class="nav-item flex-fill"><button type="button" class="nav-link w-100 {{ $gi === $activeTab ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#p{{ $gi }}">{{ $groupName }}</button></li>
@endforeach
</ul>
<div class="tab-content">
@foreach(array_values($methods) as $gi => $list)
<div class="tab-pane fade {{ $gi === $activeTab ? 'show active' : '' }}" id="p{{ $gi }}"><div class="row g-3">
@foreach($list as $m)
<div class="col-6 col-md-3"><label class="pay"><input type="radio" name="payment_method" value="{{ $m['name'] }}" data-label="{{ $m['name'] }}" data-fee="{{ $m['fee'] }}" @checked($oldPay === $m['name'])><div class="in"><b>{{ $m['name'] }}</b><small>+Rp {{ $money($m['fee']) }}</small></div></label></div>
@endforeach
</div></div>
@endforeach
</div></section>

<section class="sec" id="s4"><div class="sec-h"><span class="num">04</span><div><h3>Detail Kontak</h3><p>Status transaksi dikirim via WhatsApp</p></div></div><div class="panel"><label class="lbl" for="whatsapp">No. WhatsApp <i>&bull;</i></label>
<div class="input-group"><span class="input-group-text" style="background:rgba(255,255,255,.06);border-color:var(--line);color:#fff">+62</span><input id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="form-control @error('whatsapp') is-invalid @enderror" placeholder="812 3456 7890" inputmode="numeric"></div>
@error('whatsapp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
<small class="muted d-block mt-2">Pastikan nomor aktif WhatsApp untuk menerima invoice dan status transaksi.</small></div></section>
</div>

<div class="col-lg-4"><aside class="sum"><div class="t">Ringkasan Pesanan</div>
<div class="d-flex gap-3 align-items-center">@include('partials.game-art', ['game' => $game, 'base' => 'gicon', 'style' => 'width:48px;height:48px;border-radius:.7rem;font-size:1.4rem'])<div><b class="text-white">Joki {{ $game->nama_game }}</b></div></div>
<div class="k">Keranjang <span id="cCount"></span></div><div id="cartList"></div><div id="cartInputs"></div>
<div class="k">Akun tujuan</div><div class="v empty" id="sAkun">Belum diisi</div><div class="k">Metode pembayaran</div><div class="v empty" id="sPay">Belum dipilih</div>
<hr style="border-color:var(--line)"><div class="r"><span>Subtotal</span><span id="sSub">Rp 0</span></div><div class="r"><span>Biaya Layanan</span><span id="sFee">Rp 0</span></div>
<div class="tot"><span class="text-white fw-bold">Total Pembayaran</span><b id="sTot">Rp 0</b></div>
@auth
<button type="submit" id="go" class="btn btn-cta" disabled>Isi keranjang dulu</button>
@else
<a href="{{ route('login') }}" class="btn btn-cta">Login untuk memesan</a>
@endauth
</aside></div>
</form>

<div class="ginfo mt-5"><h3 class="h4">Joki {{ $game->nama_game }} | Paimon Store</h3>
<p>Ingin menyelesaikan berbagai aktivitas di {{ $game->nama_game }} tanpa harus menghabiskan banyak waktu untuk grinding? Paimon Store menyediakan layanan joki yang dikerjakan booster berpengalaman, dengan proses yang jelas dan status yang bisa dipantau kapan saja.</p></div>
</div></main>
@endsection

@push('scripts')
<script>
/* Keranjang di sisi browser (hanya tampilan). Yang dikirim ke server adalah
   input tersembunyi items[service_id]=jumlah. Harga & total dihitung ulang di server. */
const f=document.getElementById('orderForm'),$=i=>document.getElementById(i),rp=n=>'Rp '+n.toLocaleString('id-ID');
const esc=s=>s.replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const cards=[...document.querySelectorAll('.nom')];
let cart={};
const oldItems=@json($oldItems);
cards.forEach(c=>{const q=parseInt(oldItems[c.dataset.id]||0,10);if(q>0)cart[c.dataset.id]={name:c.dataset.name,price:+c.dataset.price,qty:Math.min(99,q)}});
cards.forEach(c=>c.addEventListener('click',()=>{const id=c.dataset.id,it=cart[id]||(cart[id]={name:c.dataset.name,price:+c.dataset.price,qty:0});it.qty=Math.min(99,it.qty+1);calc()}));
$('cartList').addEventListener('click',e=>{const b=e.target.closest('[data-act]');if(!b)return;const id=b.dataset.id,it=cart[id];if(!it)return;
if(b.dataset.act==='plus')it.qty=Math.min(99,it.qty+1);if(b.dataset.act==='minus')it.qty--;
if(b.dataset.act==='rm'||it.qty<1)delete cart[id];calc()});
function calc(){const ids=Object.keys(cart).filter(id=>cart[id].qty>0),p=f.querySelector('input[name=payment_method]:checked');
const sub=ids.reduce((t,id)=>t+cart[id].price*cart[id].qty,0),fee=ids.length&&p?+p.dataset.fee:0,n=ids.reduce((t,id)=>t+cart[id].qty,0);
cards.forEach(c=>{const it=cart[c.dataset.id];c.classList.toggle('sel',!!it);c.querySelector('.qb').textContent=it?'\u00d7'+it.qty:''});
$('cartList').innerHTML=ids.length?ids.map(id=>{const it=cart[id];return '<div class="ci"><div class="flex-grow-1"><div class="nm">'+esc(it.name)+'</div><div class="st"><button type="button" data-act="minus" data-id="'+id+'" aria-label="Kurangi">&minus;</button><b class="text-white">'+it.qty+'</b><button type="button" data-act="plus" data-id="'+id+'" aria-label="Tambah">+</button></div></div><div class="text-end"><div class="pr">'+rp(it.price*it.qty)+'</div><button type="button" class="rm" data-act="rm" data-id="'+id+'" aria-label="Hapus"><i class="bi bi-trash3"></i></button></div></div>'}).join(''):'<div class="cart-empty">Keranjang masih kosong. Klik layanan untuk menambahkan.</div>';
$('cartInputs').innerHTML=ids.map(id=>'<input type="hidden" name="items['+id+']" value="'+cart[id].qty+'">').join('');
const set=(i,t,e)=>{$(i).textContent=t;if(e!==undefined)$(i).classList.toggle('empty',e)};
$('cCount').textContent=n?'('+n+' item)':'';
set('sAkun',f.account_email.value||'Belum diisi',!f.account_email.value);set('sPay',p?p.dataset.label:'Belum dipilih',!p);
set('sSub',rp(sub));set('sFee',rp(fee));set('sTot',rp(ids.length?sub+fee:0));
const go=$('go');if(go){go.disabled=!ids.length;go.textContent=ids.length?'Buat Pesanan':'Isi keranjang dulu'}}
f.addEventListener('input',calc);f.addEventListener('change',calc);
const secs=[...document.querySelectorAll('.sec')],steps=[...document.querySelectorAll('.stp-l li')];
function sc(){let c=0;secs.forEach((e,i)=>{if(e.getBoundingClientRect().top<230)c=i});steps.forEach((li,i)=>li.classList.toggle('on',i<=c))}
addEventListener('scroll',sc);sc();calc();
</script>
@endpush
