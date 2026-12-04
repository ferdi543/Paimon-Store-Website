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
    // Susun tab kategori: kategori yang punya layanan "(1%)" ditampilkan per region + pilihan persen
    $packer  = app(\App\Services\RegionPackager::class);
    // foto pertama yang ada dari layanan yang diberikan (mis. versi 100% atau 1%), kalau tidak ada pakai gambar game
    $showLogo = ! in_array($game->theme, config('paimon.tanpa_logo_paket', []), true);
    // kategori yang kartunya tampil tanpa logo/foto
    $kategoriTanpaLogo = ['Other Services', 'Quest'];
    $imgOf   = fn (...$svcs) => collect($svcs)->first(fn ($x) => $x && $x->gambar_url)?->gambar_url ?? ($showLogo ? $game->gambar_url : null);
    $packs   = [];
    $svcMap  = []; // dipakai JS: id => info layanan
    $gi = 0;
    foreach ($groups as $kategori => $list) {
        $packs[$kategori] = $packer->pack($list);
        if ($packs[$kategori]) {
            foreach ($packs[$kategori] as $ri => $r) {
                foreach (['full', 'pct'] as $k) {
                    if ($r[$k]) {
                        $svcMap[$r[$k]->id] = ['n' => $r[$k]->nama_layanan, 'p' => (int) $r[$k]->harga, 'pct' => $k === 'pct', 'b' => $r['full']?->nama_layanan ?? $r['pct']->baseName(), 'pane' => "pk-$gi", 'rg' => "rg-$gi-$ri"];
                    }
                }
            }
        } else {
            foreach ($list as $svc) {
                $svcMap[$svc->id] = ['n' => $svc->nama_layanan, 'p' => (int) $svc->harga, 'pct' => false, 'b' => $svc->nama_layanan, 'pane' => "pk-$gi", 'rg' => null];
            }
        }
        $gi++;
    }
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
<section class="sec" id="s1"><div class="sec-h"><span class="num">01</span><div><h3>Pilih Paket</h3><p>Pilih kategori, lalu klik layanan untuk menambah ke keranjang. Bisa lebih dari satu.</p></div></div>
@error('items')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
@if($groups->isNotEmpty())
<div class="ptabs" role="tablist">
@foreach($groups as $kategori => $list)
<button type="button" class="ptab {{ $loop->first ? 'active' : '' }}" data-pane="pk-{{ $loop->index }}">{{ $kategori }}<em class="pc"></em></button>
@endforeach
</div>
@foreach($groups as $kategori => $list)
@php $gi = $loop->index; $regions = $packs[$kategori]; $tanpaLogo = in_array($kategori, $kategoriTanpaLogo, true); @endphp
<div class="ppane {{ $loop->first ? 'show' : '' }}" id="pk-{{ $gi }}">
@if($regions)
<div class="rg-lbl">Pilih daerah</div>
<div class="rgs">
@foreach($regions as $ri => $r)
@php $rn = $r['full']?->nama_layanan ?? $r['pct']->baseName(); $ru = $tanpaLogo ? null : $imgOf($r['full'], $r['pct']); @endphp
<button type="button" class="rg {{ $loop->first ? 'active' : '' }} {{ $ru ? '' : 'rg-noimg' }}" data-rg="rg-{{ $gi }}-{{ $ri }}">@if($ru)<img class="rg-i" src="{{ $ru }}" alt="">@endif<span>{{ $rn }}</span><em class="rgb"></em></button>
@endforeach
</div>
@foreach($regions as $ri => $r)
@php $rn = $r['full']?->nama_layanan ?? $r['pct']->baseName(); $ru = $tanpaLogo ? null : $imgOf($r['full'], $r['pct']); @endphp
<div class="rg-panel {{ $loop->first ? 'show' : '' }}" id="rg-{{ $gi }}-{{ $ri }}" data-full="{{ $r['full']?->id }}" data-pct="{{ $r['pct']?->id }}">
<div class="rg-head">@if($ru)<img class="rg-img" src="{{ $ru }}" alt="">@endif
<div><h4>{{ $rn }}</h4><div class="rg-sub">@if($r['pct'])Rp {{ $money($r['pct']->harga) }} / 1%@endif @if($r['pct'] && $r['full']) &nbsp;&bull;&nbsp; @endif @if($r['full'])100% (Full) Rp {{ $money($r['full']->harga) }}@endif</div></div></div>
<div class="rg-lbl">Pilih jumlah persen</div>
<div class="rg-chips">
@if($r['pct'])@foreach([10, 25, 50, 75] as $n)<button type="button" class="rg-chip" data-v="{{ $n }}">{{ $n }}%</button>@endforeach @endif
@if($r['full'])<button type="button" class="rg-chip" data-v="100">100% Full</button>@endif
</div>
@if($r['pct'])
<div class="rg-lbl">Atau ketik sendiri (1-99%)</div>
<div class="rg-step"><button type="button" data-d="-1" aria-label="Kurangi">&minus;</button><input type="number" class="form-control rg-in" min="1" max="99" inputmode="numeric" placeholder="0" aria-label="Persen {{ $rn }}"><span class="text-white fw-bold">%</span><button type="button" data-d="1" aria-label="Tambah">+</button></div>
@endif
<div class="rg-foot"><div><small class="muted d-block">Di keranjang</small><span class="rg-cur">Belum dipilih</span></div><button type="button" class="btn btn-gold btn-sm rg-clr"><i class="bi bi-trash3 me-1"></i>Hapus</button></div>
</div>
@endforeach
@else
<div class="row g-3">
@foreach($list as $s)
@php $su = $tanpaLogo ? null : $imgOf($s); @endphp
<div class="col-12 col-md-6 col-xl-4"><button type="button" class="nom pkg" data-id="{{ $s->id }}" data-name="{{ $s->nama_layanan }}" data-price="{{ $s->harga }}"><div class="in">
<div class="pk-top">@if($su)<img class="pk-ic" src="{{ $su }}" alt="">@elseif($showLogo && ! $tanpaLogo)<span class="pk-ic pk-ic-i"><i class="bi {{ $game->icon ?: 'bi-controller' }}"></i></span>@endif<b>{{ $s->nama_layanan }}</b></div>
<div class="pk-bot"><span class="pk-cart"><i class="bi bi-cart-plus"></i></span><svg class="pk-const" viewBox="0 0 160 28" preserveAspectRatio="none" aria-hidden="true"><polyline points="2,16 32,6 62,20 92,12 122,22 156,8" fill="none" stroke="currentColor" stroke-width=".8" opacity=".35"/><circle cx="32" cy="6" r="1.6" fill="currentColor"/><circle cx="92" cy="12" r="1.6" fill="currentColor"/><circle cx="156" cy="8" r="2" fill="currentColor"/></svg><span class="pk-price">Rp {{ $money($s->harga) }}</span></div>
</div><span class="qb"></span></button></div>
@endforeach
</div>
@endif
</div>
@endforeach
@else
<div class="glass p-4 text-center muted">Belum ada layanan untuk game ini.</div>
@endif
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
   input tersembunyi items[service_id]=jumlah. Harga & total dihitung ulang di server.
   Layanan "(1%)": jumlah = persen yang dipilih (1-99). */
const f=document.getElementById('orderForm'),$=i=>document.getElementById(i),rp=n=>'Rp '+n.toLocaleString('id-ID');
const esc=s=>s.replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const SV=@json($svcMap);
const cards=[...document.querySelectorAll('.nom')];
let cart={};
const oldItems=@json($oldItems);
Object.keys(oldItems).forEach(id=>{const q=parseInt(oldItems[id]||0,10);if(q>0&&SV[id])cart[id]={name:SV[id].n,price:SV[id].p,qty:Math.min(99,q)}});
cards.forEach(c=>c.addEventListener('click',()=>{const id=c.dataset.id,it=cart[id]||(cart[id]={name:c.dataset.name,price:+c.dataset.price,qty:0});it.qty=Math.min(99,it.qty+1);calc()}));
$('cartList').addEventListener('click',e=>{const b=e.target.closest('[data-act]');if(!b)return;const id=b.dataset.id,it=cart[id];if(!it)return;
if(b.dataset.act==='plus')it.qty=Math.min(99,it.qty+1);if(b.dataset.act==='minus')it.qty--;
if(b.dataset.act==='rm'||it.qty<1)delete cart[id];calc()});
const isPct=id=>!!(SV[id]&&SV[id].pct);
function calc(){const ids=Object.keys(cart).filter(id=>cart[id].qty>0),p=f.querySelector('input[name=payment_method]:checked');
const sub=ids.reduce((t,id)=>t+cart[id].price*cart[id].qty,0),fee=ids.length&&p?+p.dataset.fee:0,n=ids.reduce((t,id)=>t+(isPct(id)?1:cart[id].qty),0);
cards.forEach(c=>{const it=cart[c.dataset.id];c.classList.toggle('sel',!!it);c.querySelector('.qb').textContent=it?'\u00d7'+it.qty:''});
const cnt={};ids.forEach(id=>{const s=SV[id];if(s)cnt[s.pane]=(cnt[s.pane]||0)+(isPct(id)?1:cart[id].qty)});
document.querySelectorAll('.ptab').forEach(t=>{const k=cnt[t.dataset.pane]||0,e=t.querySelector('.pc');e.textContent=k||'';e.style.display=k?'inline-block':'none'});
document.querySelectorAll('.rg-panel').forEach(pn=>{const cur=curPct(pn),d=pn.dataset,it=cart[d.pct]||cart[d.full],inp=pn.querySelector('.rg-in');
pn.querySelectorAll('[data-v]').forEach(b=>b.classList.toggle('on',+b.dataset.v===cur));
if(inp&&document.activeElement!==inp)inp.value=cart[d.pct]?cart[d.pct].qty:'';
pn.querySelector('.rg-cur').textContent=cur?(cur===100?'100% (Full)':cur+'%')+' \u2014 '+rp(it.price*it.qty):'Belum dipilih';
const b=document.querySelector('[data-rg="'+pn.id+'"] .rgb');b.textContent=cur?(cur===100?'Full':cur+'%'):'';b.style.display=cur?'inline-block':'none'});
$('cartList').innerHTML=ids.length?ids.map(id=>{const it=cart[id],pc=isPct(id),label=pc?SV[id].b+' ('+it.qty+'%)':it.name;return '<div class="ci"><div class="flex-grow-1"><div class="nm">'+esc(label)+'</div><div class="st"><button type="button" data-act="minus" data-id="'+id+'" aria-label="Kurangi">&minus;</button><b class="text-white">'+it.qty+(pc?'%':'')+'</b><button type="button" data-act="plus" data-id="'+id+'" aria-label="Tambah">+</button></div></div><div class="text-end"><div class="pr">'+rp(it.price*it.qty)+'</div><button type="button" class="rm" data-act="rm" data-id="'+id+'" aria-label="Hapus"><i class="bi bi-trash3"></i></button></div></div>'}).join(''):'<div class="cart-empty">Keranjang masih kosong. Klik layanan untuk menambahkan.</div>';
$('cartInputs').innerHTML=ids.map(id=>'<input type="hidden" name="items['+id+']" value="'+cart[id].qty+'">').join('');
const set=(i,t,e)=>{$(i).textContent=t;if(e!==undefined)$(i).classList.toggle('empty',e)};
$('cCount').textContent=n?'('+n+' item)':'';
set('sAkun',f.account_email.value||'Belum diisi',!f.account_email.value);set('sPay',p?p.dataset.label:'Belum dipilih',!p);
set('sSub',rp(sub));set('sFee',rp(fee));set('sTot',rp(ids.length?sub+fee:0));
const go=$('go');if(go){go.disabled=!ids.length;go.textContent=ids.length?'Buat Pesanan':'Isi keranjang dulu'}}
f.addEventListener('input',calc);f.addEventListener('change',calc);

/* tab kategori + pilihan region + persen */
function showPane(id){document.querySelectorAll('.ptab').forEach(t=>t.classList.toggle('active',t.dataset.pane===id));document.querySelectorAll('.ppane').forEach(p=>p.classList.toggle('show',p.id===id))}
function showRg(id){const pn=document.getElementById(id);if(!pn)return;const pane=pn.closest('.ppane');pane.querySelectorAll('.rg').forEach(b=>b.classList.toggle('active',b.dataset.rg===id));pane.querySelectorAll('.rg-panel').forEach(x=>x.classList.toggle('show',x===pn))}
document.querySelectorAll('.ptab').forEach(t=>t.addEventListener('click',()=>showPane(t.dataset.pane)));
function curPct(pn){const d=pn.dataset;return cart[d.pct]?cart[d.pct].qty:(cart[d.full]?100:0)}
function setRg(pn,v){const d=pn.dataset;if(d.full)delete cart[d.full];if(d.pct)delete cart[d.pct];
if(v>=100&&d.full)cart[d.full]={name:SV[d.full].n,price:SV[d.full].p,qty:1};
else if(v>=1&&d.pct)cart[d.pct]={name:SV[d.pct].n,price:SV[d.pct].p,qty:Math.min(99,v)};
calc()}
document.addEventListener('click',e=>{const rb=e.target.closest('.rg');if(rb){showRg(rb.dataset.rg);return}
const pn=e.target.closest('.rg-panel');if(!pn)return;
const v=e.target.closest('[data-v]');if(v){const n=+v.dataset.v;setRg(pn,curPct(pn)===n?0:n);return}
const st=e.target.closest('[data-d]');if(st){const c=curPct(pn),d=+st.dataset.d;if(c>=100&&d>0)return;setRg(pn,Math.max(0,Math.min(99,c+d)));return}
if(e.target.closest('.rg-clr'))setRg(pn,0)});
document.addEventListener('input',e=>{const i=e.target.closest('.rg-in');if(!i)return;const n=parseInt(i.value,10);if(isNaN(n))return;setRg(i.closest('.rg-panel'),Math.max(0,Math.min(99,n)))});
document.addEventListener('focusout',e=>{if(e.target.closest&&e.target.closest('.rg-in'))calc()});
document.addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target.closest&&e.target.closest('.rg-in'))e.preventDefault()});
const first=Object.keys(cart)[0];if(first&&SV[first]){showPane(SV[first].pane);if(SV[first].rg)showRg(SV[first].rg)}

const secs=[...document.querySelectorAll('.sec')],steps=[...document.querySelectorAll('.stp-l li')];
function sc(){let c=0;secs.forEach((e,i)=>{if(e.getBoundingClientRect().top<230)c=i});steps.forEach((li,i)=>li.classList.toggle('on',i<=c))}
addEventListener('scroll',sc);sc();calc();
</script>
@endpush