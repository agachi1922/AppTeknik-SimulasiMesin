<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-900">Edit Mesin</h1>
            <a href="{{ route('admin.mesin.index') }}" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">← Kembali</a>
        </div>

        <form method="POST" action="{{ route('admin.mesin.update', $machine) }}"
              class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-semibold text-slate-700">Kode</label>
                <input name="kode" value="{{ old('kode', $machine->kode) }}"
                       class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-200"/>
                @error('kode') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Nama Mesin</label>
                <input name="nama" value="{{ old('nama', $machine->nama) }}"
                       class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-200"/>
                @error('nama') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700">Lokasi (optional)</label>
                <input name="lokasi" value="{{ old('lokasi', $machine->lokasi) }}"
                       class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-200"/>
            </div>

            <label class="flex items-center gap-3">
                <input type="checkbox" name="is_active" value="1" class="rounded"
                       @checked(old('is_active', $machine->is_active))>
                <span class="text-sm font-semibold text-slate-700">Active</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button class="rounded-2xl bg-blue-900 text-white px-5 py-3 text-sm font-semibold hover:bg-blue-800">Update</button>
                <a href="{{ route('admin.mesin.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
