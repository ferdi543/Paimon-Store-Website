@extends('layouts.store')

@section('title', 'Proses Pesanan | Paimon Store')

@section('content')
@php
    // Penjelasan singkat status untuk hasil pencarian invoice.
    $hint = [
        'unpaid'     => 'Menunggu pembayaran.',
        'paid'       => 'Pembayaran diterima, menunggu giliran dikerjakan.',
        'antrian'    => 'Pesanan dalam antrian pengerjaan.',
        'dikerjakan' => 'Pesananmu sedang dikerjakan.',
        'selesai'    => 'Pesanan sudah selesai dikerjakan.',
        'expired'    => 'Batas waktu pembayaran sudah lewat.',
    ];
    $waiting = $summary['paid_orders_count'] + $summary['queued_orders_count'];
    // Tanda perubahan data, dipakai JS untuk memuat ulang halaman jika ada pesanan baru dikerjakan/selesai.
    $signature = collect($active_jobs)->pluck('invoice_masked')->implode(',').'|'.$summary['paid_orders_count'].'|'.$summary['queued_orders_count'];
@endphp

<main class="container st-wrap" id="stRoot" data-sig="{{ $signature }}" data-server="{{ $server_timestamp }}" data-feed="{{ route('status.feed') }}">
    <h2 class="mb-1">Proses Pesanan</h2>
    <p class="muted mb-4">Pantau pesanan yang sedang dikerjakan dan berapa lama pengerjaannya, secara real-time.</p>

    {{-- ===== Cek Pesanan (cari lewat invoice) ===== --}}
    <section class="glass st-card mb-4">
        <h5 class="mb-1">Cek Pesanan</h5>
        <p class="muted small mb-3">Masukkan nomor invoice untuk melihat status pesananmu.</p>
        <form method="GET" action="{{ route('status.index') }}" class="st-search">
            <div class="field"><i class="bi bi-receipt lead"></i>
                <input type="text" name="invoice" value="{{ $searched }}" class="form-control" placeholder="PS-20261204-XXXXX" aria-label="Nomor invoice" maxlength="40" autocomplete="off">
            </div>
            <button type="submit" class="btn btn-cta">Cari Pesanan</button>
        </form>

        @if($searched !== '')
            @if($lookup)
                <div class="st-result mt-3">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div><b>{{ $lookup['invoice'] }}</b><div class="muted small">{{ $lookup['game'] }}</div></div>
                        <span class="badge {{ $lookup['status_badge'] }}">{{ $lookup['status_label'] }}</span>
                    </div>
                    <ul class="st-services">
                        @foreach($lookup['services'] as $svc)
                            <li><span>{{ $svc['nama_layanan'] }}</span><em>&times;{{ $svc['qty'] }}</em></li>
                        @endforeach
                    </ul>
                    <p class="mb-0 small">{{ $hint[$lookup['status']] ?? '' }}</p>
                    @if($lookup['started_at_timestamp'])
                        <div class="st-clock mt-2"><i class="bi bi-stopwatch"></i>
                            <span>Sudah dikerjakan</span>
                            <b class="st-run" data-start="{{ $lookup['started_at_timestamp'] }}">{{ $lookup['elapsed_label'] }}</b>
                        </div>
                        <div class="muted small mt-1">Mulai dikerjakan {{ $lookup['started_at_formatted'] }}@if($lookup['total_estimasi_jam']) &middot; estimasi total {{ $lookup['total_estimasi_jam'] }} jam @endif</div>
                    @endif
                </div>
            @else
                <div class="alert alert-warning mt-3 mb-0">Pesanan dengan invoice <b>{{ $searched }}</b> tidak ditemukan. Periksa lagi nomor invoicenya.</div>
            @endif
        @endif
    </section>

    {{-- ===== Ringkasan ===== --}}
    <div class="st-chips mb-4">
        <div class="glass"><b>{{ $summary['active_orders_count'] }}</b><span>Sedang dikerjakan</span></div>
        <div class="glass"><b>{{ $waiting }}</b><span>Menunggu giliran</span></div>
        <div class="glass"><b>{{ $summary['available_count'] }}/{{ $summary['total_workers'] }}</b><span>Penjoki tersedia</span></div>
    </div>

    {{-- ===== Daftar pesanan yang sedang dikerjakan ===== --}}
    <section class="glass st-card">
        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
            <div><h5 class="mb-0">Pesanan Sedang Dikerjakan</h5><small class="muted">Waktu dihitung sejak admin menandai pesanan sebagai Dikerjakan.</small></div>
            <span class="st-live"><i></i>Live</span>
        </div>

        @if(count($active_jobs) === 0)
            <div class="text-center py-4 muted"><i class="bi bi-hourglass fs-2 d-block mb-2"></i>Belum ada pesanan yang sedang dikerjakan.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Invoice</th><th>Game</th><th>Layanan</th><th>Penjoki</th><th>Lama pengerjaan</th><th class="text-end">Estimasi</th></tr></thead>
                    <tbody>
                    @foreach($active_jobs as $job)
                        <tr>
                            <td><code class="st-inv">#{{ $job['invoice_masked'] }}</code></td>
                            <td>{{ $job['game']['nama_game'] }}</td>
                            <td>{{ $job['services'][0]['nama_layanan'] ?? '-' }}@if(count($job['services']) > 1) <span class="muted">+{{ count($job['services']) - 1 }} lainnya</span>@endif</td>
                            <td>{{ $job['worker']['nama'] }}</td>
                            <td>
                                <b class="st-run" data-start="{{ $job['started_at_timestamp'] }}">{{ $job['elapsed_label'] }}</b>
                                <small class="d-block muted">sejak {{ $job['started_at_formatted'] }}</small>
                            </td>
                            <td class="text-end">
                                @if($job['total_estimasi_jam']){{ $job['total_estimasi_jam'] }} jam @else - @endif
                                @if(!is_null($job['remaining_hours']))<small class="d-block muted">&plusmn; {{ $job['remaining_hours'] }} jam lagi</small>@endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
@endsection

@push('scripts')
<script>
(function () {
  var root = document.getElementById('stRoot');
  if (!root) return;

  /* Selisih jam server dan jam browser, supaya timer akurat walau jam perangkat salah. */
  var offset = (+root.dataset.server) * 1000 - Date.now();

  function fmt(sec) {
    var h = Math.floor(sec / 3600), m = Math.floor(sec % 3600 / 60), s = sec % 60;
    return h + ' jam ' + String(m).padStart(2, '0') + ' menit ' + String(s).padStart(2, '0') + ' detik';
  }

  /* Tampilkan lama pengerjaan yang berjalan tiap detik. */
  function tick() {
    document.querySelectorAll('.st-run').forEach(function (el) {
      var start = +el.dataset.start;
      if (!start) return;
      el.textContent = fmt(Math.max(0, Math.floor((Date.now() + offset) / 1000 - start)));
    });
  }
  tick();
  setInterval(tick, 1000);

  /* Cek perubahan data tiap 20 detik; jika ada pesanan masuk/keluar dari "Dikerjakan", muat ulang halaman. */
  setInterval(function () {
    fetch(root.dataset.feed, { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        var sig = d.active_jobs.map(function (j) { return j.invoice_masked; }).join(',') +
                  '|' + d.summary.paid_orders_count + '|' + d.summary.queued_orders_count;
        if (sig !== root.dataset.sig) location.reload();
      })
      .catch(function () {});
  }, 20000);
})();
</script>
@endpush
