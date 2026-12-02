{{--
  Gambar/ikon game. Parameter:
    $game  : model Game
    $base  : class dasar ('art' untuk kartu beranda, 'gicon' untuk header/ringkasan)
    $style : (opsional) inline style
  Jika game punya gambar -> tampil foto (blur di belakang + gambar utuh di depan).
  Jika tidak -> kotak gradien + ikon Bootstrap Icons.
--}}
@php
    $theme = $game->theme ?: 'gi';
@endphp
@if($game->gambar)
<div class="{{ $base }} g-{{ $theme }} gimg" @if(!empty($style)) style="{{ $style }}" @endif><img class="gbg" src="{{ $game->gambar_url }}" alt=""><img class="gfg" src="{{ $game->gambar_url }}" alt="{{ $game->nama_game }}"></div>
@else
<div class="{{ $base }} g-{{ $theme }}" @if(!empty($style)) style="{{ $style }}" @endif><i class="bi {{ $game->icon ?: 'bi-controller' }}"></i></div>
@endif
