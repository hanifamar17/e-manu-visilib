{{-- Notifikasi gaya e-manu (Notyf). Kesalahan validasi tetap tampil di dalam form. Pesan di-escape karena Notyf memakai innerHTML. --}}
@if (session('status') || session('error') || session('warning'))
<script>
document.addEventListener('DOMContentLoaded', () => {
  @if (session('status')) emanuNotify(@json(e(session('status')))); @endif
  @if (session('error')) emanuNotify(@json(e(session('error'))), false); @endif
  @if (session('warning')) emanuWarn(@json(e(session('warning')))); @endif
});
</script>
@endif
