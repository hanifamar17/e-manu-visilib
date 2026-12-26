<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Buku Kunjungan · {{ config('visilib.perpustakaan') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/output.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/notyf/notyf.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/notyf/notyf-emanu.css') }}">
  <style>
    @keyframes vl-spin{to{transform:rotate(360deg)}}
    .vl-spin{display:none;flex:none;width:.9em;height:.9em;border:2px solid currentColor;border-right-color:transparent;border-radius:9999px;animation:vl-spin .7s linear infinite}
    [aria-busy="true"]>.vl-spin{display:inline-block}
  </style>
</head>
<body class="font-sans antialiased select-none">
{{-- Hallmark · pre-emit critique: P4 H4 E4 S4 R5 V4 --}}

<div class="relative min-h-screen lg:grid lg:grid-cols-2">

  {{-- Sisi pindai (di HP tampil paling atas) --}}
  <main class="order-1 lg:order-2 bg-white lg:border-l border-line flex flex-col px-6 sm:px-12 lg:px-16 xl:px-24 pt-8 pb-20 lg:min-h-screen">

    <div class="flex items-center justify-between text-sm text-soft">
      <span id="tanggal">&nbsp;</span>
      <span id="jam" class="tabular-nums">&nbsp;</span>
    </div>

    <div class="flex-1 flex items-center py-10">
      <div class="w-full max-w-lg">
        <form id="f" autocomplete="off">
          <label for="kode" class="block text-[11px] font-semibold uppercase tracking-wider text-soft mb-1">ID pengunjung</label>
          <div class="flex items-end gap-3">
            <input id="kode" name="kode" required maxlength="40" autofocus autocomplete="off" inputmode="text" placeholder="Pindai atau ketik ID…"
              class="select-text flex-1 min-w-0 py-3 px-0 text-xl bg-transparent border-0 border-b border-line focus:outline-none focus:ring-0 focus:border-accent rounded-none text-ink placeholder:text-faint">
            <x-btn type="submit" v="dark" class="!px-6 !py-3 !text-sm">Catat</x-btn>
          </div>
          <p class="mt-3 mb-0 text-sm text-soft">Tempelkan kartu pada pemindai, atau ketik ID lalu tekan Enter.</p>
        </form>

        {{-- Area status: selalu ada, supaya tata letak tidak melompat --}}
        <div id="hasil" class="mt-8 border border-line px-5 py-4 min-h-[5.5rem]" role="status" aria-live="polite">
          <div id="judul" class="font-bold text-lg">Siap memindai</div>
          <div id="isi" class="text-sm mt-1 text-soft">Hasil pencatatan akan muncul di sini.</div>
        </div>
      </div>
    </div>

    <section class="w-full max-w-lg" aria-label="Terakhir tercatat">
      <h2 class="m-0 mb-2 text-[11px] font-semibold uppercase tracking-wider text-faint">Terakhir tercatat hari ini</h2>
      <ul id="terakhir" class="m-0 p-0 list-none">
        @forelse ($terakhir as $t)
          <li class="flex justify-between gap-4 py-2 border-t border-line text-sm"><span class="tabular-nums">{{ $t['jam'] }}</span><span class="text-soft">{{ $t['status'] }}</span></li>
        @empty
          <li class="py-2 border-t border-line text-sm text-faint">Belum ada kunjungan hari ini.</li>
        @endforelse
      </ul>
    </section>
  </main>

  {{-- Sisi deskripsi sistem --}}
  <section class="order-2 lg:order-1 flex items-center px-6 sm:px-12 lg:px-16 xl:px-24 pt-4 lg:pt-14 pb-20">
    <div class="w-full max-w-lg">
      <p class="m-0 text-xs font-bold uppercase tracking-wider text-accent">Buku kunjungan</p>
      <h1 class="mt-2 mb-4 text-3xl sm:text-4xl font-extrabold leading-tight">{{ config('visilib.perpustakaan') }}</h1>
      <p class="m-0 text-sm sm:text-base leading-relaxed text-soft">
        Catat kunjunganmu lewat buku kunjungan digital. Terima kasih sudah menjadi bagian dari perjalanan literasi kami.
      </p>

      <dl class="mt-12 pt-6 border-t border-line grid grid-cols-2 gap-6 text-sm m-0">
        <div>
          <dt class="text-[11px] font-semibold uppercase tracking-wider text-faint">Kunjungan hari ini</dt>
          <dd id="hariIni" class="m-0 mt-1 text-3xl font-bold tabular-nums">{{ number_format($hariIni, 0, ',', '.') }}</dd>
        </div>
        <div>
          <dt class="text-[11px] font-semibold uppercase tracking-wider text-faint">Belum punya ID?</dt>
          <dd class="m-0 mt-1 text-soft leading-relaxed">Tamu dan pengunjung dari luar cukup menghubungi petugas perpustakaan.</dd>
        </div>
      </dl>
    </div>
  </section>

  {{-- Footer transparan di dasar halaman --}}
  <footer class="absolute bottom-0 inset-x-0 px-6 sm:px-12 h-14 flex items-center justify-between text-xs text-soft">
    <span class="uppercase tracking-wide">{{ config('visilib.perpustakaan') }}</span>
    <a href="{{ route('admin.home') }}" class="hover:text-ink">@auth Dashboard admin @else Petugas @endauth</a>
  </footer>
</div>

<script src="{{ asset('vendor/notyf/notyf.min.js') }}"></script>
<script src="{{ asset('vendor/notyf/notyf-emanu.js') }}"></script>
<script>
(() => {
  const f = document.getElementById('f'), inp = document.getElementById('kode');
  const box = document.getElementById('hasil'), judul = document.getElementById('judul'), isi = document.getElementById('isi');
  const hariIni = document.getElementById('hariIni'), daftar = document.getElementById('terakhir');
  let sibuk = false, timer = null;

  // Notyf menulis pesan lewat innerHTML, jadi nama selalu di-escape dulu
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // tanggal & jam (perangkat layar scan)
  const tanggal = document.getElementById('tanggal'), jam = document.getElementById('jam');
  const tick = () => {
    const n = new Date();
    tanggal.textContent = n.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    jam.textContent = n.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
  };
  tick(); setInterval(tick, 15000);

  const gaya = {
    idle: 'mt-8 border border-line px-5 py-4 min-h-[5.5rem]',
    ok:   'mt-8 border border-accent bg-tint px-5 py-4 min-h-[5.5rem]',
    gagal:'mt-8 border border-red-700 bg-red-50 text-red-800 px-5 py-4 min-h-[5.5rem]',
  };
  const idle = () => { box.className = gaya.idle; judul.textContent = 'Siap memindai'; isi.textContent = 'Hasil pencatatan akan muncul di sini.'; isi.classList.add('text-soft'); };

  const proses = () => {
    clearTimeout(timer);
    box.className = gaya.idle;
    const sp = document.createElement('span');
    sp.className = 'vl-spin'; sp.style.display = 'inline-block'; sp.style.marginRight = '.6rem'; sp.style.verticalAlign = '-2px';
    judul.replaceChildren(sp, document.createTextNode('Memproses…'));
    isi.textContent = 'Mencari data pengunjung.'; isi.classList.add('text-soft');
  };

  // mode: ok | warn | gagal  -> kotak status + toast Notyf (gaya e-manu)
  const tampil = (mode, j, t, toast) => {
    box.className = mode === 'gagal' ? gaya.gagal : gaya.ok;
    judul.textContent = j; isi.textContent = t; isi.classList.remove('text-soft');
    if (mode === 'ok') emanuNotify(toast);
    else if (mode === 'warn') emanuWarn(toast);
    else emanuNotify(toast, false);
    clearTimeout(timer); timer = setTimeout(idle, 3500);
  };

  const isiDaftar = rows => {
    daftar.replaceChildren();
    if (!rows.length) {
      const li = document.createElement('li');
      li.className = 'py-2 border-t border-line text-sm text-faint'; li.textContent = 'Belum ada kunjungan hari ini.';
      daftar.append(li); return;
    }
    rows.forEach(r => {
      const li = document.createElement('li'), a = document.createElement('span'), b = document.createElement('span');
      li.className = 'flex justify-between gap-4 py-2 border-t border-line text-sm';
      a.className = 'tabular-nums'; a.textContent = r.jam;
      b.className = 'text-soft'; b.textContent = r.status;
      li.append(a, b); daftar.append(li);
    });
  };

  // layar kiosk: fokus selalu kembali ke kolom ID
  document.addEventListener('click', () => inp.focus());
  inp.addEventListener('blur', () => setTimeout(() => inp.focus(), 50));

  // Pemindai biasanya mengirim Enter di akhir (otomatis submit). Cadangan untuk pemindai tanpa Enter:
  // ketikan beruntun sangat cepat (< 40 ms/karakter) lalu berhenti = hasil scan, langsung dikirim.
  let t0 = 0, tLast = 0, tmr = null;
  inp.addEventListener('input', () => {
    const n = inp.value.length, now = performance.now();
    if (n === 1) t0 = now;
    tLast = now;
    clearTimeout(tmr);
    if (n >= 3) tmr = setTimeout(() => {
      const rata = (tLast - t0) / (inp.value.length - 1);
      if (!sibuk && inp.value.trim() && rata < 40) f.requestSubmit();
    }, 150);
  });
  inp.addEventListener('paste', () => setTimeout(() => { if (!sibuk && inp.value.trim().length >= 3) f.requestSubmit(); }, 50));

  f.addEventListener('submit', async e => {
    e.preventDefault();
    clearTimeout(tmr);
    const kode = inp.value.trim();
    if (!kode || sibuk) return;
    sibuk = true;
    const tombol = f.querySelector('[type=submit]');
    tombol.setAttribute('aria-busy', 'true');
    proses();
    try {
      const res = await fetch('{{ route('scan.store') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ kode }),
      });
      if (res.status === 429) { tampil('gagal', 'Terlalu cepat', 'Tunggu sebentar lalu coba lagi.', 'Terlalu cepat. Tunggu sebentar lalu coba lagi.'); return; }
      const d = await res.json();
      if (typeof d.hari_ini === 'number') hariIni.textContent = d.hari_ini.toLocaleString('id-ID');
      if (Array.isArray(d.terakhir)) isiDaftar(d.terakhir);
      if (d.success && d.ulang) tampil('warn', 'Sudah tercatat', 'Hai ' + d.nama + ', kunjunganmu baru saja dicatat.', 'Kunjungan ' + esc(d.nama) + ' sudah tercatat.');
      else if (d.success) tampil('ok', 'Selamat datang!', 'Hai ' + d.nama + ', selamat membaca!', 'Selamat datang, ' + esc(d.nama) + '. Kunjungan tercatat.');
      else if (d.galat) tampil('gagal', 'Data induk tidak terjangkau', 'Hubungi petugas, kunjungan dicatat manual.', 'Data induk tidak terjangkau. Hubungi petugas.');
      else tampil('gagal', 'ID tidak terdaftar', 'Silakan hubungi petugas.', 'ID tidak terdaftar. Hubungi petugas.');
    } catch (err) {
      tampil('gagal', 'Terjadi kesalahan', 'Sistem tidak dapat dihubungi. Coba lagi atau hubungi petugas.', 'Sistem tidak dapat dihubungi. Coba lagi.');
    } finally {
      tombol.removeAttribute('aria-busy');
      inp.value = ''; sibuk = false; inp.focus();
    }
  });
})();
</script>
</body>
</html>
