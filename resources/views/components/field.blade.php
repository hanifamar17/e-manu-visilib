@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null])
<div>
  <label for="{{ $name }}" class="block font-mono text-[11px] font-bold uppercase tracking-widest text-soft mb-1">{{ $label }}</label>
  <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
    {{ $attributes->merge(['class' => 'block w-full py-2.5 px-0 text-sm bg-transparent border-0 border-b border-line focus:outline-none focus:ring-0 focus:border-accent rounded-none text-ink placeholder:text-faint disabled:text-faint']) }}>
  @if ($hint)<p class="text-xs text-faint mt-1 mb-0">{{ $hint }}</p>@endif
  @error($name)<p class="text-xs text-red-600 mt-1 mb-0">{{ $message }}</p>@enderror
</div>
