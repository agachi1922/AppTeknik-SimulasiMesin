<x-app-layout>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-end justify-between">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Edit Troubleshooting</h1>
        <p class="text-sm text-slate-500">Perbarui data troubleshooting.</p>
      </div>
      <a href="{{ route('teknisi.troubleshooting.show', $log) }}"
         class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
        Kembali
      </a>
    </div>

    <form method="POST" action="{{ route('teknisi.troubleshooting.update', $log) }}" class="space-y-6">
      @csrf
      @method('PUT')

      <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-semibold text-slate-700">Tanggal</label>
          <input type="date" name="tanggal" value="{{ old('tanggal', $log->tanggal->toDateString()) }}"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">Mesin</label>
          <select name="mesin_id" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <option value="">- pilih mesin -</option>
            @foreach($mesins as $m)
              <option value="{{ $m->id }}" @selected(old('mesin_id', $log->mesin_id) == $m->id)>{{ $m->kode }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">PIC</label>
          <input name="pic" value="{{ old('pic', $log->pic) }}"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">Sparepart</label>
          <input name="sparepart" value="{{ old('sparepart', $log->sparepart) }}"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
        </div>

        <div class="md:col-span-2">
          <label class="text-sm font-semibold text-slate-700">Permasalahan</label>
          <textarea name="permasalahan" rows="4"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('permasalahan', $log->permasalahan) }}</textarea>
        </div>

        <div class="md:col-span-2">
          <label class="text-sm font-semibold text-slate-700">Perbaikan</label>
          <textarea name="perbaikan" rows="4"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('perbaikan', $log->perbaikan) }}</textarea>
        </div>
      </div>

      <div class="flex justify-end">
        <button class="rounded-xl bg-slate-900 text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-800">
          Update
        </button>
      </div>
    </form>
  </div>
</x-app-layout>
