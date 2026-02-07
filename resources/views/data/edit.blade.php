<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Data</h1>
                <p class="text-slate-600 mt-1">Update data produksi / mesin.</p>
            </div>

            <a href="{{ route('data.index') }}"
               class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                ← Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700 text-sm">
                <div class="font-semibold mb-1">Ada error:</div>
                <ul class="list-disc ml-5 space-y-1">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.data.update', ['data' => $data->id]) }}"
              class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama Mesin --}}
            <div>
                <label class="text-sm font-semibold text-slate-700">Nama Mesin</label>
                <select name="machine_id" class="...">
                    <option value="">-- Pilih Mesin --</option>
                    @foreach ($mesins as $m)
                        <option value="{{ $m->id }}" @selected(old('machine_id', $data->machine_id) == $m->id)>
                            {{ $m->kode }} — {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Nama Produk --}}
            <div>
                <label class="text-sm font-semibold text-slate-700">Nama Produk</label>
                <input type="text" name="nama_produk"
                       value="{{ old('nama_produk', $data->nama_produk) }}"
                       class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3
                              focus:outline-none focus:ring-2 focus:ring-blue-200" />
            </div>

            {{-- 3 kolom --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm font-semibold text-slate-700">Warna Produk</label>
                    <input type="text" name="warna_produk"
                           value="{{ old('warna_produk', $data->warna_produk) }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3
                                  focus:outline-none focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Berat Produk</label>
                    <input type="text" name="berat_produk"
                           value="{{ old('berat_produk', $data->berat_produk) }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3
                                  focus:outline-none focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Bahan</label>
                    <input type="text" name="bahan"
                           value="{{ old('bahan', $data->bahan) }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3
                                  focus:outline-none focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            {{-- Keterangan (Dynamic) --}}
            <div x-data="{
                    rows: {{ json_encode(old('keterangan', $keteranganRows)) }},
                    add(){ this.rows.push(''); },
                    remove(i){ this.rows.splice(i,1); if(this.rows.length===0) this.rows.push(''); }
                }">
                <div class="flex items-center justify-between">
                    <label class="text-sm font-semibold text-slate-700">Keterangan</label>

                    <button type="button" @click="add()"
                            class="rounded-2xl bg-blue-900 text-white px-4 py-2 text-sm font-semibold hover:bg-blue-800">
                        + Tambah Keterangan
                    </button>
                </div>

                <select name="issue_status" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-blue-200">
                    <option value="closed" @selected(old('issue_status', $data->issue_status) === 'closed')>Closed</option>
                    <option value="open" @selected(old('issue_status', $data->issue_status) === 'open')>Open</option>
                </select>

                <div class="mt-3 space-y-3">
                    <template x-for="(val, i) in rows" :key="i">
                        <div class="flex gap-2">
                            <input type="text" :name="`keterangan[${i}]`"
                                   x-model="rows[i]"
                                   placeholder="Tulis keterangan…"
                                   class="flex-1 rounded-2xl border border-slate-200 px-4 py-3
                                          focus:outline-none focus:ring-2 focus:ring-blue-200" />

                            <button type="button" @click="remove(i)"
                                    class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Hapus
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button class="rounded-2xl bg-blue-900 text-white px-5 py-3 text-sm font-semibold hover:bg-blue-800">
                    Update
                </button>

                <a href="{{ route('data.index') }}"
                   class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 text-center">
                    Batal
                </a>
            </div>

        </form>
    </div>
</x-app-layout>
