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
</head>
<body class="font-sans antialiased">

<div class="relative min-h-screen lg:grid lg:grid-cols-2">

  {{-- Sisi form pindai (di HP tampil paling atas) --}}
  <main class="order-1 lg:order-2 flex items-center bg-white lg:border-l border-line px-6 sm:px-12 lg:px-16 xl:px-24 pt-14 pb-16 lg:pb-20">
    <div class="w-full max-w-lg">
      <form id="f" autocomplete="off">
        <label for="kode" class="block text-[11px] font-semibold uppercase tracking-wider text-soft mb-1">ID pengunjung</label>
        <div class="flex items-end gap-3">
          <input id="kode" name="kode" required maxlength="40" autofocus autocomplete="off" inputmode="text" placeholder="Pindai atau ketik ID…"
            class="flex-1 min-w-0 py-3 px-0 text-xl bg-transparent border-0 border-b border-line focus:outline-none focus:ring-0 focus:border-accent rounded-none text-ink placeholder:text-faint">
          <x-btn type="submit" v="dark" class="!px-6 !py-3 !text-sm">Catat</x-btn>
        </div>
        <p class="mt-3 mb-0 text-sm text-soft">Tempelkan kartu pada pemindai, atau ketik ID lalu tekan Enter.</p>
      </form>

      <div id="hasil" class="mt-6 hidden border px-5 py-4" role="status" aria-live="polite">
        <div id="judul" class="font-extrabold text-lg"></div>
        <div id="isi" class="text-sm mt-1"></div>
      </div>
    </div>
  </main>

  {{-- Sisi deskripsi sistem --}}
  <section class="order-2 lg:order-1 flex items-center px-6 sm:px-12 lg:px-16 xl:px-24 pt-4 lg:pt-14 pb-20">
    <div class="w-full max-w-lg">
      <p class="m-0 text-xs font-bold uppercase tracking-wider text-accent">Buku kunjungan</p>
      <h1 class="mt-2 mb-4 text-3xl sm:text-4xl font-extrabold leading-tight">{{ config('visilib.perpustakaan') }}</h1>
      <p class="m-0 text-sm sm:text-base leading-relaxed text-soft">
        Catat kunjunganmu dengan mudah lewat buku kunjungan digital. Sistem ini membantu layanan perpustakaan
        berjalan lebih efisien, menjadi bahan evaluasi kinerja perpustakaan, dan membuat pengalaman semua
        pengunjung lebih baik. Terima kasih sudah menjadi bagian dari perjalanan literasi kami!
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
    <a href="{{ route('login') }}" class="hover:text-ink">Petugas</a>
  </footer>
</div>

<script>
(() => {
  const f = document.getElementById('f'), inp = document.getElementById('kode');
  const box = document.getElementById('hasil'), judul = document.getElementById('judul'), isi = document.getElementById('isi');
  const hariIni = document.getElementById('hariIni');
  let sibuk = false, timer = null;

  const tampil = (ok, j, t) => {
    box.className = 'mt-6 border px-5 py-4 ' + (ok ? 'border-accent bg-tint' : 'border-red-700 bg-red-50 text-red-800');
    judul.textContent = j; isi.textContent = t;
    clearTimeout(timer); timer = setTimeout(() => box.classList.add('hidden'), 3500);
  };

  // layar kiosk: fokus selalu kembali ke kolom ID
  document.addEventListener('click', () => inp.focus());
  inp.addEventListener('blur', () => setTimeout(() => inp.focus(), 50));

  f.addEventListener('submit', async e => {
    e.preventDefault();
    const kode = inp.value.trim();
    if (!kode || sibuk) return;
    sibuk = true;
    try {
      const res = await fetch('{{ route('scan.store') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ kode }),
      });
      if (res.status === 429) { tampil(false, 'Terlalu cepat', 'Tunggu sebentar lalu coba lagi.'); return; }
      const d = await res.json();
      if (typeof d.hari_ini === 'number') hariIni.textContent = d.hari_ini.toLocaleString('id-ID');
      if (d.success && d.ulang) tampil(true, 'Sudah tercatat', 'Hai ' + d.nama + ', kunjunganmu baru saja dicatat.');
      else if (d.success) tampil(true, 'Selamat datang!', 'Hai ' + d.nama + ', selamat membaca!');
      else if (d.galat) tampil(false, 'Data induk tidak terjangkau', 'Hubungi petugas, kunjungan dicatat manual.');
      else tampil(false, 'ID tidak terdaftar', 'Silakan hubungi petugas.');
    } catch (err) {
      tampil(false, 'Terjadi kesalahan', 'Sistem tidak dapat dihubungi. Coba lagi atau hubungi petugas.');
    } finally {
      inp.value = ''; sibuk = false; inp.focus();
    }
  });
})();
</script>
</body>
</html>