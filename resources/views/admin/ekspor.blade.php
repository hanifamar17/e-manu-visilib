@extends('layouts.admin')
@section('title', 'Ekspor')

@section('content')
<h1 class="page-title text-2xl font-bold mt-2 mb-2">Ekspor kunjungan</h1>
<p class="mt-0 mb-8 text-sm text-soft max-w-lg">Unduh data kunjungan (.xlsx) per bulan, semester, atau tahun ajaran. Berisi sheet <b>Kunjungan</b> (detail) dan <b>Rekap</b>. Tahun ajaran dihitung 1 Juli – 30 Juni; Gasal Juli–Desember, Genap Januari–Juni.</p>

<form method="GET" action="{{ route('admin.ekspor.unduh') }}" class="max-w-md flex flex-col gap-6">
  <x-select label="Rentang" name="jenis" :options="['bulan' => 'Per bulan', 'semester' => 'Per semester', 'tahun_ajaran' => 'Per tahun ajaran']" value="bulan" />

  <div data-grup="bulan">
    <x-field label="Bulan" name="bulan" type="month" :value="now()->format('Y-m')" />
  </div>

  <div data-grup="semester tahun_ajaran" class="flex flex-col gap-6">
    <x-select label="Tahun ajaran" name="tahun_ajaran" :options="$daftarTa" :value="$taSekarang" />
    <div data-grup="semester">
      <x-select label="Semester" name="semester" :options="['gasal' => 'Gasal (Juli – Desember)', 'genap' => 'Genap (Januari – Juni)']" value="gasal" />
    </div>
  </div>

  <x-select label="Status pengunjung" name="tipe" :options="config('visilib.tipe')" blank="Semua" />

  <div class="flex gap-2 mt-2">
    <x-btn type="submit" v="dark"><i class="ph ph-download-simple"></i> Unduh Excel</x-btn>
  </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const jenis = document.getElementById('jenis');
  const atur = () => document.querySelectorAll('[data-grup]').forEach(el => {
    const tampil = el.dataset.grup.split(' ').includes(jenis.value);
    el.classList.toggle('hidden', !tampil);
    el.querySelectorAll('input,select').forEach(i => { if (i.closest('[data-grup]') === el) i.disabled = !tampil; });
  });
  jenis.addEventListener('change', atur); atur();
});
</script>
@endpush
