@props(['tone' => 'accent'])
@php
    $t = ['accent' => 'border-accent text-accent', 'soft' => 'border-line text-soft', 'red' => 'border-red-700 text-red-700'][$tone] ?? 'border-accent text-accent';
@endphp
<span {{ $attributes->merge(['class' => "inline-block px-2 py-0.5 border font-mono text-[11px] font-bold uppercase tracking-wider whitespace-nowrap $t"]) }}>{{ $slot }}</span>
