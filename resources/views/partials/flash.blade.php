@if (session('status'))
  <div class="mb-5 border border-accent bg-tint px-4 py-3 text-sm">
    {{ session('status') }}
    @if (session('dilewati') && count(session('dilewati')))
      <details class="mt-2">
        <summary class="cursor-pointer text-xs font-semibold">Dilewati ({{ count(session('dilewati')) }})</summary>
        <ul class="mt-1 mb-0 pl-5 text-xs list-disc">
          @foreach (array_slice(session('dilewati'), 0, 50) as $d)<li>{{ $d }}</li>@endforeach
        </ul>
      </details>
    @endif
  </div>
@endif
@if (session('error'))
  <div class="mb-5 border border-red-700 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
@endif
