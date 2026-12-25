@extends('layouts.admin')
@section('title', 'Anggota')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3 mb-2">
  <h1 class="page-title text-2xl font-bold mt-2 mb-0">Anggota</h1>
  <x-btn :href="route('admin.anggota.create')" v="dark"><i class="ph ph-plus"></i> Tambah anggota</x-btn>
</div>
<p class="mt-0 mb-6 text-sm text-soft max-w-xl">Anggota luar madrasah (alumni, masyarakat) yang memakai kartu perpustakaan. Siswa, guru, dan tendik tidak didaftarkan di sini, datanya langsung dari Master Data.</p>

<form data-lock method="GET" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-4 items-end mb-8">
  <div class="lg:col-span-2"><x-field label="Cari" name="q" :value="$f['q'] ?? null" placeholder="Nama atau kode…" enterkeyhint="search" /></div>
  <x-select label="Keaktifan" name="aktif" :options="['1' => 'Aktif', '0' => 'Nonaktif']" :value="$f['aktif'] ?? null" blank="Semua" />
  <div class="flex gap-2">
    <x-btn type="submit">Terapkan</x-btn>
    @if (array_filter($f, fn ($v) => $v !== null && $v !== ''))<x-btn :href="route('admin.anggota.index')">Reset</x-btn>@endif
  </div>
</form>

<div class="overflow-x-auto">
  <table class="w-full text-sm min-w-[560px]">
    <thead>
      <tr class="text-left text-[11px] uppercase tracking-wider text-faint">
        <th class="py-2 pr-6 font-semibold">Nama</th>
        <th class="py-2 pr-6 font-semibold">Kode</th>
        <th class="py-2 pr-6 font-semibold">Status</th>
        <th class="py-2"></th>
      </tr>
    </thead>
    <tbody>
    @forelse ($items as $a)
      <tr class="border-t border-line align-top">
        <td class="py-3 pr-6">
          <div class="font-semibold {{ $a->aktif ? '' : 'text-soft' }}">{{ $a->nama }}</div>
          @if ($a->keterangan)<div class="text-xs text-soft">{{ $a->keterangan }}</div>@endif
        </td>
        <td class="py-3 pr-6 tabular-nums text-soft">{{ $a->kode }}</td>
        <td class="py-3 pr-6 {{ $a->aktif ? 'text-soft' : 'text-red-700' }}">{{ $a->aktif ? 'Aktif' : 'Nonaktif' }}</td>
        <td class="py-3 text-right whitespace-nowrap">
          <a href="{{ route('admin.anggota.edit', $a) }}" class="text-xs font-semibold text-soft hover:text-ink cursor-pointer">Edit</a>
          <button type="button" data-hapus data-url="{{ route('admin.anggota.destroy', $a) }}" data-nama="{{ $a->nama }} ({{ $a->kode }})"
            class="ml-4 text-xs font-semibold text-red-700 hover:underline cursor-pointer">Hapus</button>
        </td>
      </tr>
    @empty
      <tr><td colspan="4" class="py-10 text-center text-faint">Belum ada anggota.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@include('partials.pager')
@endsection