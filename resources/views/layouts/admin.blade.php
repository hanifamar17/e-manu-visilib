<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex">
  <title>@yield('title', 'Admin') · Visilib MANU</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
  <link rel="stylesheet" href="{{ asset('css/output.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/notyf/notyf.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/notyf/notyf-emanu.css') }}">
  <script src="{{ asset('vendor/notyf/notyf.min.js') }}" defer></script>
  <script src="{{ asset('vendor/notyf/notyf-emanu.js') }}" defer></script>
  <style>
    @keyframes vl-spin{to{transform:rotate(360deg)}}
    .vl-spin{display:none;flex:none;width:.9em;height:.9em;border:2px solid currentColor;border-right-color:transparent;border-radius:9999px;animation:vl-spin .7s linear infinite}
    [aria-busy="true"]>.vl-spin{display:inline-block}
  </style>
</head>
<body class="font-sans antialiased">
@php
    $menu = [
        'Ringkasan' => [['Dashboard', 'ph-squares-four', 'admin.home', 'admin.home']],
        'Data' => [
            ['Kunjungan', 'ph-footprints', 'admin.kunjungan.index', 'admin.kunjungan.*'],
            ['Anggota', 'ph-identification-card', 'admin.anggota.index', 'admin.anggota.*'],
            ['Ekspor Data', 'ph-download-simple', 'admin.ekspor', 'admin.ekspor*'],
        ],
    ];
    $u = auth()->user();
@endphp
{{-- CSS inline: sama dengan sidebar e-manu --}}
<style>
  :root{--accent-soft:var(--tint)}
  .adm-side{position:fixed;top:0;bottom:0;left:0;z-index:40;width:16rem;display:flex;flex-direction:column;background:var(--paper);border-right:1px solid var(--line)}
  .adm-brand{height:4rem;flex-shrink:0;display:flex;align-items:center;gap:.625rem;padding:0 1.25rem;border-bottom:1px solid var(--line);text-decoration:none;color:inherit}
  .adm-nav{flex:1;overflow-y:auto;padding:.5rem .75rem}
  .adm-group{font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--ink-faint);margin:1.25rem .5rem .5rem}
  .adm-link{display:flex;align-items:center;gap:.75rem;min-height:35px;padding:0 .75rem 0 .625rem;font-size:12px;font-weight:600;letter-spacing:.02em;text-transform:uppercase;color:var(--ink-soft);border-left:2px solid transparent;border-bottom:1px solid var(--line);text-decoration:none;touch-action:manipulation;user-select:none}
  .adm-link:hover{background:var(--accent-soft);color:var(--ink)}
  .adm-link:active{transform:scale(.98)}
  .adm-link.is-active{background:var(--accent-soft);color:var(--accent);border-left-color:var(--accent)}
  .adm-foot{flex-shrink:0;border-top:1px solid var(--line);padding:1rem}
  .adm-btn{display:flex;width:100%;justify-content:center;align-items:center;gap:.5rem;height:2rem;font-size:13px;font-weight:600;border:1px solid var(--line);background:transparent;color:var(--ink);cursor:pointer;touch-action:manipulation}
  .adm-btn:hover{background:var(--ink);color:var(--paper);border-color:var(--ink)}
  .adm-top,.adm-veil{display:none}
  .adm-main{padding-left:16rem;min-width:0}
  /* lebar konten seragam di semua halaman admin */
  .adm-main > div{box-sizing:border-box;width:100%;max-width:72rem;margin-left:auto;margin-right:auto;padding:2rem 2rem 4rem}
  .adm-main .page-title{font-size:1.5rem;line-height:2rem}
  .adm-main .page-title::before{content:"ADMIN";display:block;font-size:12px;line-height:1rem;font-weight:700;letter-spacing:.06em;color:var(--accent);margin-bottom:.25rem}
  /* form tambah/ubah: tombol kembali tampil, jarak judul dirapatkan */
  .adm-main .back-form + *{margin-top:1.5rem !important}
  @media (max-width:1023px){
    .adm-side{transform:translateX(-100%);visibility:hidden;transition:transform .2s,visibility .2s}
    .adm-side.is-open{transform:none;visibility:visible}
    .adm-top{display:flex;position:sticky;top:0;z-index:30;height:3.5rem;align-items:center;gap:.75rem;padding:0 1rem;background:var(--paper);border-bottom:1px solid var(--line)}
    .adm-veil.is-open{display:block;position:fixed;inset:0;z-index:30;background:rgba(0,0,0,.4)}
    .adm-main{padding-left:0}
    .adm-main > div{padding:1.5rem 1.25rem 3rem}
  }
  @media print{.adm-side,.adm-top{display:none}.adm-main{padding-left:0}}
</style>
<header class="adm-top">
  <button type="button" id="admBuka" aria-label="Buka menu" aria-controls="admSide" aria-expanded="false" style="padding:.5rem;margin-left:-.5rem;cursor:pointer;touch-action:manipulation"><i class="ph ph-list text-xl"></i></button>
  <span class="font-bold text-[15px]">visilib</span>
  <span class="font-mono text-[11px] uppercase tracking-widest text-[var(--ink-soft)]">Admin</span>
</header>
<div id="admTirai" class="adm-veil"></div>
<aside id="admSide" class="adm-side">
  <a href="{{ route('admin.home') }}" class="adm-brand">
    <span class="font-bold tracking-tight text-[15px]">visilib</span>
    <span class="text-[var(--ink-faint)]">/</span>
    <span class="font-mono text-[11px] uppercase tracking-widest text-[var(--ink-soft)]">Admin</span>
  </a>
  <nav class="adm-nav">
    @foreach ($menu as $grup => $items)
      <p class="adm-group">{{ $grup }}</p>
      @foreach ($items as [$label, $icon, $route, $pola])
        <a href="{{ route($route) }}" @class(['adm-link', 'is-active' => request()->routeIs($pola)]) @if (request()->routeIs($pola)) aria-current="page" @endif>
          <i class="ph {{ $icon }} text-base"></i> {{ $label }}
        </a>
      @endforeach
    @endforeach
    <p class="adm-group">Lainnya</p>
    <a href="{{ route('scan') }}" class="adm-link"><i class="ph ph-arrow-square-out text-base"></i> Layar Scan</a>
  </nav>
  <div class="adm-foot">
    <p class="text-sm font-semibold truncate m-0">{{ $u->name }}</p>
    <p class="font-mono text-[11px] text-[var(--ink-soft)] truncate mt-0 mb-1">{{ $u->email }}</p>
    <p class="font-mono text-[10px] uppercase tracking-widest text-[var(--ink-faint)] mt-0 mb-3">Admin</p>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="adm-btn"><i class="ph ph-sign-out"></i> Keluar</button>
    </form>
  </div>
</aside>

<div class="adm-main">
  <div class="text-ink">
    @include('partials.flash')
    @yield('content')
  </div>
</div>

{{-- Dialog hapus (dipakai semua halaman) --}}
<dialog id="dlgHapus" class="m-auto p-0 w-[92vw] max-w-md border border-line bg-paper text-ink backdrop:bg-black/40">
  <form method="POST" class="flex flex-col gap-3 p-6">
    @csrf @method('DELETE')
    <h2 class="m-0 text-lg font-extrabold">Hapus data?</h2>
    <p class="m-0 text-sm font-bold" data-nama></p>
    <p class="m-0 text-sm text-soft">Tindakan ini tidak bisa dibatalkan.</p>
    <div class="flex justify-end gap-2 mt-2">
      <x-btn data-tutup>Batal</x-btn>
      <x-btn type="submit" v="red">Ya, hapus</x-btn>
    </div>
  </form>
</dialog>

<script>
(() => {
  const nav = document.getElementById('admSide'), buka = document.getElementById('admBuka'), tirai = document.getElementById('admTirai');
  const set = open => { nav.classList.toggle('is-open', open); tirai.classList.toggle('is-open', open); buka.setAttribute('aria-expanded', open); };
  buka.addEventListener('click', () => set(true));
  tirai.addEventListener('click', () => set(false));
  addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
  addEventListener('pageshow', () => set(false));
})();

document.addEventListener('DOMContentLoaded', () => {
  // anti klik ganda: hanya tombol yang diklik yang berputar, tombol submit lain dipudarkan
  document.querySelectorAll('form[data-lock]').forEach(f => f.addEventListener('submit', e => {
    if (f.dataset.busy) { e.preventDefault(); return; }
    f.dataset.busy = '1';
    f.querySelectorAll('[type=submit]').forEach(b => {
      if (!e.submitter || b === e.submitter) b.setAttribute('aria-busy', 'true');
      else b.classList.add('opacity-60');
    });
  }));
  window.addEventListener('pageshow', () => document.querySelectorAll('form[data-lock]').forEach(f => {
    delete f.dataset.busy;
    f.querySelectorAll('[type=submit]').forEach(b => { b.removeAttribute('aria-busy'); b.classList.remove('opacity-60'); });
  }));

  // dialog hapus
  const dlg = document.getElementById('dlgHapus');
  document.querySelectorAll('[data-hapus]').forEach(b => b.addEventListener('click', () => {
    dlg.querySelector('form').action = b.dataset.url;
    dlg.querySelector('[data-nama]').textContent = b.dataset.nama;
    dlg.showModal();
  }));
  dlg.querySelector('[data-tutup]').addEventListener('click', () => dlg.close());
  dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
});
</script>
@stack('scripts')
</body>
</html>