@extends('layouts.admin')
@section('title', $a->exists ? 'Edit anggota' : 'Tambah anggota')

@section('content')
<a data-lock href="{{ route('admin.anggota.index') }}" class="back-form inline-flex items-center gap-2 text-sm font-semibold text-soft hover:text-ink"><i class="ph ph-arrow-left"></i> Kembali</a>

<h1 class="page-title text-2xl font-bold mt-2 mb-8">{{ $a->exists ? 'Edit anggota' : 'Tambah anggota' }}</h1>

<form data-lock method="POST" action="{{ $a->exists ? route('admin.anggota.update', $a) : route('admin.anggota.store') }}" class="max-w-md flex flex-col gap-6">
  @csrf
  @if ($a->exists) @method('PUT') @endif

  <x-field label="Kode kartu" name="kode" :value="$a->kode" required maxlength="20" autofocus hint="Huruf, angka, titik, garis bawah, strip. Disarankan berawalan AG-, mis. AG-001, supaya tidak bentrok dengan NISN atau kode guru." />
  <x-field label="Nama" name="nama" :value="$a->nama" required maxlength="150" />
  <x-field label="Keterangan" name="keterangan" :value="$a->keterangan" maxlength="150" hint="Opsional: alumni, instansi, alamat." />

  <label class="flex items-center gap-2 text-sm cursor-pointer select-none">
    <input type="hidden" name="aktif" value="0">
    <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $a->aktif ?? true)) class="rounded-none border-line text-accent focus:ring-0">
    Aktif (bisa mencatat kunjungan)
  </label>

  <div class="flex gap-2 mt-2">
    <x-btn type="submit" v="dark">Simpan</x-btn>
    <x-btn :href="route('admin.anggota.index')">Batal</x-btn>
  </div>
</form>
@endsection
