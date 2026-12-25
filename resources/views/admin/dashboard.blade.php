@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
@php
  $tipe = config('visilib.tipe');
  $kartu = [
    'Hari ini' => $stat['hari_ini'],
    'Bulan ini' => $stat['bulan_ini'],
    'Tahun ajaran' => $stat['tahun_ajaran'],
    'Anggota aktif' => $stat['anggota_aktif'],
  ];
@endphp
<h1 class="page-title text-2xl font-bold mt-2 mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-10">
  @foreach ($kartu as $label => $n)
    <div class="p-4 border border-[var(--line)]">
      <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-[var(--ink-soft)] m-0">{{ $label }}</p>
      <p class="text-3xl font-bold m-0 mt-1">{{ number_format($n, 0, ',', '.') }}</p>
    </div>
  @endforeach
</div>

@if ($perTipe->isNotEmpty())
  <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-[var(--ink-soft)] m-0 mb-3">Hari ini per status</p>
  <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-10">
    @foreach ($perTipe as $t => $n)
      <div class="p-3 border border-[var(--line)] text-sm flex justify-between gap-2">
        <span>{{ $tipe[$t] ?? $t }}</span><span class="font-mono font-bold">{{ $n }}</span>
      </div>
    @endforeach
  </div>
@endif

<div class="flex items-baseline justify-between mb-3">
  <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-[var(--ink-soft)] m-0">Kunjungan terakhir</p>
  <a data-lock href="{{ route('admin.kunjungan.index') }}"
     class="underline text-xs cursor-pointer touch-manipulation select-none transition hover:text-[var(--ink)] active:scale-95">
    Lihat semua
  </a>
</div>
<div class="space-y-2 mb-10">
  @forelse ($terakhir as $k)
    <div class="p-3 border border-[var(--line)] flex flex-wrap justify-between gap-2 text-sm">
      <span class="font-semibold">{{ $k->nama }} <span class="font-mono text-[11px] text-[var(--ink-soft)] font-normal">&middot; {{ $tipe[$k->tipe] ?? $k->tipe }}@if ($k->keterangan) &middot; {{ $k->keterangan }}@endif</span></span>
      <span class="font-mono text-[11px]">{{ $k->waktu_kunjungan->translatedFormat('D, j M Y') }} &middot; {{ $k->waktu_kunjungan->format('H:i') }}</span>
    </div>
  @empty
    <div class="py-8 text-center border border-[var(--line)] font-mono text-[11px] font-bold uppercase tracking-widest text-[var(--ink-faint)]">— KOSONG —</div>
  @endforelse
</div>

@endsection
