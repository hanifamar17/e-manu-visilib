@props(['label' => null, 'name', 'options' => [], 'value' => null, 'blank' => null])
<div>
  @if ($label)
    <label for="{{ $name }}" class="block font-mono text-[11px] font-bold uppercase tracking-widest text-soft mb-1">{{ $label }}</label>
  @endif
  <select id="{{ $name }}" name="{{ $name }}"
    {{ $attributes->merge(['class' => 'block w-full py-2.5 px-0 text-sm bg-transparent border-0 border-b border-line focus:outline-none focus:ring-0 focus:border-accent rounded-none text-ink disabled:text-faint']) }}>
    @if ($blank !== null)<option value="">{{ $blank }}</option>@endif
    @foreach ($options as $v => $l)
      <option value="{{ $v }}" @selected((string) old($name, $value) === (string) $v)>{{ $l }}</option>
    @endforeach
  </select>
  @error($name)<p class="text-xs text-red-600 mt-1 mb-0">{{ $message }}</p>@enderror
</div>
