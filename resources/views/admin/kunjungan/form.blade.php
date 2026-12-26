@extends('layouts.admin')
@section('title', $k->exists ? 'Edit kunjungan' : 'Catat kunjungan')

@section('content')
@php $tamu = $k->exists && $k->sumber === 'tamu'; @endphp
<a data-lock href="{{ route('admin.kunjungan.index') }}" class="back-form inline-flex items-center gap-2 text-sm font-semibold text-soft hover:text-ink"><i class="ph ph-arrow-left"></i> Kembali</a>

<h1 class="page-title text-2xl font-bold mt-2 mb-8">{{ $k->exists ? 'Edit kunjungan' : 'Catat kunjungan' }}</h1>

@if ($k->exists && ! $tamu)
  <p class="mt-0 mb-6 text-sm text-soft border border-line px-4 py-3 max-w-md">
    <b class="text-ink">{{ $k->nama }}</b> · {{ config('visilib.tipe')[$k->tipe] ?? $k->tipe }}@if ($k->kode) · {{ $k->kode }}@endif<br>
    Identitas berasal dari Master Data dan tidak bisa diubah di sini. Hanya waktu kunjungan yang boleh diperbaiki.
  </p>
@endif

<form data-lock method="POST" action="{{ $k->exists ? route('admin.kunjungan.update', $k) : route('admin.kunjungan.store') }}" class="max-w-md flex flex-col gap-6">
  @csrf
  @if ($k->exists) @method('PUT') @endif

  @unless ($k->exists)
    <x-select label="Jenis" name="jenis" :options="['kode' => 'Warga madrasah / anggota (pakai ID)', 'tamu' => 'Tamu (buku tamu)']" value="kode" />

    <div data-grup="kode">
      <x-field label="ID pengunjung" name="kode" maxlength="20" autofocus hint="NISN siswa, kode guru/tendik, atau kode anggota. Data diambil dari Master Data." />
    </div>

    <div data-grup="tamu" class="flex flex-col gap-6">
      <x-field label="Nama tamu" name="nama" maxlength="150" />
      <x-field label="Asal / instansi" name="keterangan" maxlength="150" hint="Opsional." />
    </div>
  @endunless

  @if ($tamu)
    <x-field label="Nama tamu" name="nama" :value="$k->nama" required maxlength="150" />
    <x-field label="Asal / instansi" name="keterangan" :value="$k->keterangan" maxlength="150" />
  @endif

  <div class="grid grid-cols-2 gap-x-5">
    <x-field label="Tanggal" name="tanggal" type="date" :value="$k->waktu_kunjungan?->format('Y-m-d')" required />
    <x-field label="Jam (24 jam)" name="jam" :value="$k->waktu_kunjungan?->format('H:i')" required maxlength="5" inputmode="numeric" placeholder="13:30" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" title="Format JJ:MM, contoh 13:30" />
  </div>

  <div class="flex gap-2 mt-2">
    <x-btn type="submit" v="dark">Simpan</x-btn>
    @unless ($k->exists)
      <x-btn type="submit" name="lagi" value="1">Simpan &amp; tambah lagi</x-btn>
    @endunless
    <x-btn :href="route('admin.kunjungan.index')">Batal</x-btn>
  </div>
</form>
@endsection

@unless ($k->exists)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const jenis = document.getElementById('jenis');
  const atur = () => document.querySelectorAll('[data-grup]').forEach(el => {
    const tampil = el.dataset.grup === jenis.value;
    el.classList.toggle('hidden', !tampil);
    el.querySelectorAll('input').forEach(i => i.disabled = !tampil);
  });
  const fokus = () => document.querySelector('[data-grup]:not(.hidden) input')?.focus();
  jenis.addEventListener('change', () => { atur(); fokus(); }); atur(); fokus();
});
</script>
@endpush
@endunless
