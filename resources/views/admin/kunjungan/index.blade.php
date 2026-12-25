@extends('layouts.admin')
@section('title', 'Kunjungan')

@section('content')
@php $tipe = config('visilib.tipe'); $sumber = config('visilib.sumber'); @endphp
<div class="flex flex-wrap items-end justify-between gap-3 mb-6">
  <div>
    <h1 class="page-title text-2xl font-bold mt-2 mb-0">Kunjungan</h1>
  </div>
  <x-btn :href="route('admin.kunjungan.create')" v="dark"><i class="ph ph-plus"></i> Catat manual / tamu</x-btn>
</div>

<form data-lock method="GET" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-x-5 gap-y-4 items-end mb-8">
  <div class="lg:col-span-2"><x-field label="Cari" name="q" :value="$f['q'] ?? null" placeholder="Nama atau ID…" enterkeyhint="search" /></div>
  <x-select label="Status" name="tipe" :options="$tipe" :value="$f['tipe'] ?? null" blank="Semua" />
  <x-field label="Dari" name="dari" type="date" :value="$f['dari'] ?? null" />
  <x-field label="Sampai" name="sampai" type="date" :value="$f['sampai'] ?? null" />
  <div class="flex gap-2 lg:col-span-5">
    <x-btn type="submit">Terapkan</x-btn>
    @if (array_filter($f))<x-btn :href="route('admin.kunjungan.index')">Reset</x-btn>@endif
  </div>
</form>

<div class="overflow-x-auto">
  <table class="w-full text-sm min-w-[640px]">
    <thead>
      <tr class="text-left text-[11px] uppercase tracking-wider text-faint">
        <th class="py-2 pr-6 font-semibold">Waktu</th>
        <th class="py-2 pr-6 font-semibold">Nama</th>
        <th class="py-2 pr-6 font-semibold">ID</th>
        <th class="py-2 pr-6 font-semibold">Sumber</th>
        <th class="py-2"></th>
      </tr>
    </thead>
    <tbody>
    @forelse ($items as $k)
      <tr class="border-t border-line align-top">
        <td class="py-3 pr-6 whitespace-nowrap tabular-nums">
          <div>{{ $k->waktu_kunjungan->translatedFormat('j M Y') }}</div>
          <div class="text-xs text-soft">{{ $k->waktu_kunjungan->format('H:i') }}</div>
        </td>
        <td class="py-3 pr-6">
          <div class="font-semibold">{{ $k->nama }}</div>
          <div class="text-xs text-soft">{{ $tipe[$k->tipe] ?? $k->tipe }}@if ($k->keterangan) &middot; {{ $k->keterangan }}@endif</div>
        </td>
        <td class="py-3 pr-6 tabular-nums text-soft">{{ $k->kode ?: '—' }}</td>
        <td class="py-3 pr-6 text-soft">{{ $sumber[$k->sumber] ?? $k->sumber }}</td>
        <td class="py-3 text-right whitespace-nowrap">
          <a href="{{ route('admin.kunjungan.edit', $k) }}" class="text-xs font-semibold text-soft hover:text-ink cursor-pointer">Edit</a>
          <button type="button" data-hapus data-url="{{ route('admin.kunjungan.destroy', $k) }}" data-nama="{{ $k->nama }} · {{ $k->waktu_kunjungan->format('d-m-Y H:i') }}"
            class="ml-4 text-xs font-semibold text-red-700 hover:underline cursor-pointer">Hapus</button>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="py-10 text-center text-faint">Tidak ada data ditemukan.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@include('partials.pager')
@endsection