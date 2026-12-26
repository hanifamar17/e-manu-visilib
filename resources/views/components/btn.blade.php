@props(['href' => null, 'v' => 'line', 'type' => 'button'])
@php
    $base = 'inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-semibold border cursor-pointer touch-manipulation select-none transition active:scale-[0.97] aria-busy:opacity-60 aria-busy:pointer-events-none';
    $va = [
        'line'   => 'border-line bg-white text-ink hover:bg-ink hover:text-paper hover:border-ink',
        'dark'   => 'border-ink bg-ink text-paper hover:bg-accent hover:border-accent',
        'danger' => 'border-line bg-white text-red-700 hover:bg-red-700 hover:text-white hover:border-red-700',
        'red'    => 'border-red-700 bg-red-700 text-white hover:bg-red-800 hover:border-red-800',
    ];
    $cls = $base.' '.($va[$v] ?? $va['line']);
@endphp
@if ($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $cls]) }}>{{ $slot }}</a>
@else
  <button type="{{ $type }}" {{ $attributes->merge(['class' => $cls]) }}><span class="vl-spin" aria-hidden="true"></span>{{ $slot }}</button>
@endif
