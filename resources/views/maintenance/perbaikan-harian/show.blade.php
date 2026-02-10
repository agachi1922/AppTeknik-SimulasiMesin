<x-app-layout>
<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">

  <div class="flex justify-between items-center">
    <h1 class="text-2xl font-extrabold">Detail Perbaikan Harian</h1>
    <div class="flex gap-2">
      <a href="{{ route('maintenance.perbaikan-harian.edit',$log) }}"
         class="rounded-xl border px-4 py-2 text-sm font-semibold">Edit</a>
      <a href="{{ route('maintenance.perbaikan-harian.print',$log) }}"
         target="_blank"
         class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold">
        Print
      </a>
    </div>
  </div>

  <div class="bg-white rounded-3xl border p-6 space-y-3 text-sm">
    <div><b>Tanggal:</b> {{ $log->tanggal->format('d-m-Y') }}</div>
    <div><b>Mesin:</b> {{ $log->mesin?->kode }}</div>
    <div><b>PIC:</b> {{ $log->pic }}</div>
    <div><b>Sparepart:</b> {{ $log->sparepart }}</div>
    <div><b>Permasalahan:</b><br>{{ $log->permasalahan }}</div>
    <div><b>Perbaikan:</b><br>{{ $log->perbaikan }}</div>
    <div><b>Breakdown:</b> {{ $log->is_breakdown ? 'YA' : 'TIDAK' }}</div>
    <div><b>Downtime:</b> {{ $log->downtime_minutes }} menit</div>
  </div>

</div>
</x-app-layout>
