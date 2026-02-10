<x-app-layout>
<div class="max-w-3xl mx-auto px-4 py-8 space-y-6">

  <div class="flex justify-between">
    <div>
      <h1 class="text-2xl font-extrabold">Tambah Laporan Suhu Mesin</h1>
      <p class="text-sm text-slate-500">Monitoring suhu mesin produksi</p>
    </div>
    <a href="{{ route('maintenance.suhu.index') }}"
       class="rounded-xl border px-4 py-2 text-sm font-semibold">
      Kembali
    </a>
  </div>

  <form method="POST" action="{{ route('maintenance.suhu.store') }}">
    @csrf

    <div class="bg-white rounded-3xl border p-6 space-y-5">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="font-semibold text-sm">Tanggal</label>
          <input type="date" name="tanggal"
            value="{{ now()->toDateString() }}"
            class="mt-2 w-full rounded-xl border px-3 py-2.5">
        </div>

        <div>
          <label class="font-semibold text-sm">Jam</label>
          <input type="time" name="jam"
            value="{{ now()->format('H:i') }}"
            class="mt-2 w-full rounded-xl border px-3 py-2.5">
        </div>

        <div>
          <label class="font-semibold text-sm">Mesin</label>
          <select name="mesin_id"
            class="mt-2 w-full rounded-xl border px-3 py-2.5">
            @foreach($mesins as $m)
              <option value="{{ $m->id }}">{{ $m->kode }} — {{ $m->nama }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="font-semibold text-sm">Titik Suhu</label>
          <input name="titik" placeholder="Barrel 1 / Heater / Mold"
            class="mt-2 w-full rounded-xl border px-3 py-2.5">
        </div>
      </div>

      <div>
        <label class="font-semibold text-sm">Suhu (°C)</label>
        <input name="suhu" type="number" step="0.1"
          class="mt-2 w-full rounded-xl border px-3 py-2.5">
      </div>

      <div>
        <label class="font-semibold text-sm">PIC</label>
        <input name="pic"
          class="mt-2 w-full rounded-xl border px-3 py-2.5">
      </div>

      <div>
        <label class="font-semibold text-sm">Keterangan</label>
        <textarea name="keterangan" rows="3"
          class="mt-2 w-full rounded-xl border px-3 py-2.5"></textarea>
      </div>

      <div class="flex justify-end">
        <button class="rounded-xl bg-slate-900 text-white px-6 py-2.5 font-semibold">
          Simpan
        </button>
      </div>

    </div>
  </form>
</div>
</x-app-layout>
