<x-app-layout>
<div class="min-h-screen bg-slate-50/40">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Tambah Perbaikan Harian</h1>
        <p class="text-sm text-slate-500">Laporan perbaikan & breakdown mesin</p>
      </div>
      <a href="{{ route('maintenance.perbaikan-harian.index') }}"
         class="rounded-xl border px-4 py-2 text-sm font-semibold bg-white hover:bg-slate-50">
        Kembali
      </a>
    </div>

    <form method="POST" action="{{ route('maintenance.perbaikan-harian.store') }}">
      @csrf

      <div class="bg-white rounded-3xl border border-slate-200 shadow-sm">
        <div class="p-6 sm:p-8 space-y-6">

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="text-sm font-semibold">Tanggal</label>
              <input type="date" name="tanggal" value="{{ now()->toDateString() }}"
                     class="mt-2 w-full rounded-xl border px-3 py-2.5">
            </div>

            <div>
              <label class="text-sm font-semibold">Mesin</label>
              <select name="mesin_id" class="mt-2 w-full rounded-xl border px-3 py-2.5">
                <option value="">- pilih mesin -</option>
                @foreach($mesins as $m)
                  <option value="{{ $m->id }}">{{ $m->kode }} — {{ $m->nama }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="text-sm font-semibold">PIC</label>
              <input name="pic" class="mt-2 w-full rounded-xl border px-3 py-2.5">
            </div>

            <div>
              <label class="text-sm font-semibold">Sparepart</label>
              <input name="sparepart" class="mt-2 w-full rounded-xl border px-3 py-2.5">
            </div>
          </div>

          <div>
            <label class="text-sm font-semibold">Permasalahan</label>
            <textarea name="permasalahan" rows="4"
              class="mt-2 w-full rounded-xl border px-3 py-2.5"></textarea>
          </div>

          <div>
            <label class="text-sm font-semibold">Perbaikan</label>
            <textarea name="perbaikan" rows="4"
              class="mt-2 w-full rounded-xl border px-3 py-2.5"></textarea>
          </div>

          {{-- Breakdown --}}
          <div class="border-t pt-5 space-y-4">
            <label class="inline-flex items-center gap-2 font-semibold">
              <input type="checkbox" name="is_breakdown" value="1" id="is_breakdown">
              Breakdown Mesin
            </label>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="text-sm font-semibold">Downtime Start</label>
                <input type="datetime-local" name="downtime_start" id="dt_start"
                       class="mt-2 w-full rounded-xl border px-3 py-2.5">
              </div>

              <div>
                <label class="text-sm font-semibold">Downtime End</label>
                <input type="datetime-local" name="downtime_end" id="dt_end"
                       class="mt-2 w-full rounded-xl border px-3 py-2.5">
              </div>

              <div>
                <label class="text-sm font-semibold">Downtime (menit)</label>
                <input readonly id="dt_minutes"
                       class="mt-2 w-full rounded-xl border bg-slate-100 px-3 py-2.5">
              </div>
            </div>
          </div>

        </div>

        <div class="px-6 sm:px-8 py-5 border-t flex justify-end">
          <button class="rounded-xl bg-slate-900 text-white px-6 py-2.5 font-semibold">
            Simpan
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
const start = document.getElementById('dt_start');
const end   = document.getElementById('dt_end');
const out   = document.getElementById('dt_minutes');

function calc() {
  if (!start.value || !end.value) return out.value='';
  const s = new Date(start.value);
  const e = new Date(end.value);
  if (e > s) out.value = Math.round((e - s) / 60000);
}
start?.addEventListener('change', calc);
end?.addEventListener('change', calc);
</script>
</x-app-layout>
