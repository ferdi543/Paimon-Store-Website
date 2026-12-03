<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Admin') | Paimon Store</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('assets/style.css') }}" rel="stylesheet">
<link href="{{ asset('assets/admin.css') }}" rel="stylesheet">
</head><body class="adm">
@include('partials.admin-sidebar')
<div class="side-backdrop" id="sideBackdrop"></div>
<div class="adm-body">
@include('partials.admin-topbar')
@include('partials.flash')
<main class="main">
@yield('content')
</main>
</div>
@stack('modals')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/admin.js') }}"></script>
<script>
(function () {
  var side = document.getElementById('adminSide'), back = document.getElementById('sideBackdrop');
  function toggle(open) { side.classList.toggle('open', open); back.classList.toggle('show', open); }
  document.querySelectorAll('[data-side-toggle]').forEach(function (b) { b.addEventListener('click', function () { toggle(!side.classList.contains('open')); }); });
  back.addEventListener('click', function () { toggle(false); });
})();
</script>
@stack('scripts')
</body></html>
