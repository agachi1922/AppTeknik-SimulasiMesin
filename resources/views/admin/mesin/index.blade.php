<div x-data="machineDetailModal()"> 
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Master Mesin</h1>
                <p class="text-slate-600 mt-1">Kelola daftar mesin untuk dropdown produksi.</p>
            </div>

            <a href="{{ route('admin.mesin.create') }}"
               class="rounded-2xl bg-blue-900 text-white px-4 py-2 text-sm font-semibold hover:bg-blue-800">
                + Tambah Mesin
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm">
            <form method="GET" class="flex gap-2">
                <input name="q" value="{{ $q }}" placeholder="Cari kode/nama/lokasi..."
                       class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-200"/>
                <button class="rounded-2xl bg-blue-900 text-white px-4 py-3 text-sm font-semibold">Search</button>
                <a href="{{ route('admin.mesin.index') }}"
                   class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Reset
                </a>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <tr class="text-left">
                            <th class="px-5 py-4">Kode</th>
                            <th class="px-5 py-4">Nama</th>
                            <th class="px-5 py-4">Lokasi</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($machines as $m)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-900 whitespace-nowrap">{{ $m->kode }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $m->nama }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $m->lokasi ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    @if($m->is_active)
                                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">Active</span>
                                    @else
                                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <button type="button"
                                            @click="openDetail({{ $m->id }})"
                                            class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Detail
                                        </button>

                                        <a href="{{ route('admin.mesin.edit', $m) }}"
                                           class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.mesin.destroy', $m) }}"
                                              onsubmit="return confirm('Hapus mesin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-600">Belum ada mesin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-4 border-t border-slate-200">
                {{ $machines->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

    {{-- Modal Detail --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-50">
        <div class="absolute inset-0 bg-black/40" @click="open=false"></div>

        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="w-full max-w-2xl bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden"
                 @click.stop
            >
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div class="font-bold text-slate-900">Detail Mesin</div>
                    <button @click="open=false" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Tutup
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    <template x-if="loading">
                        <div class="text-slate-600">Loading...</div>
                    </template>

                    <template x-if="!loading && data?.error">
                        <div class="text-red-600" x-text="data.error"></div>
                    </template>

                    <template x-if="!loading && data && !data.error">
                        <div class="space-y-5">

                            {{-- Rincian --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="text-xs text-slate-500">Kode</div>
                                    <div class="font-bold text-slate-900" x-text="data.kode"></div>
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="text-xs text-slate-500">Nama</div>
                                    <div class="font-bold text-slate-900" x-text="data.nama"></div>
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="text-xs text-slate-500">Lokasi</div>
                                    <div class="font-semibold text-slate-900" x-text="data.lokasi ?? '-'"></div>
                                </div>
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="text-xs text-slate-500">Status</div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                                          :class="data.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">
                                        <span x-text="data.is_active ? 'Active' : 'Inactive'"></span>
                                    </span>
                                </div>
                            </div>

                            {{-- Spesifikasi --}}
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="text-xs text-slate-500 mb-2">Spesifikasi</div>
                                <div class="text-sm text-slate-800 whitespace-pre-line"
                                     x-text="data.spesifikasi ?? '-'"></div>
                            </div>

                            {{-- Produk --}}
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="text-xs text-slate-500 mb-2">Produk Terkait</div>

                                <template x-if="(data.produk?.length ?? 0) === 0">
                                    <div class="text-sm text-slate-600">Belum ada produk tercatat.</div>
                                </template>

                                <template x-if="(data.produk?.length ?? 0) > 0">
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="p in data.produk" :key="p">
                                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-900 text-xs font-semibold"
                                                  x-text="p"></span>
                                        </template>
                                    </div>
                                </template>
                            </div>

                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function machineDetailModal() {
    return {
        open: false,
        loading: false,
        data: null,

        async openDetail(id) {
            this.open = true;
            this.loading = true;
            this.data = null;

            try {
                const url = `{{ url('/admin/mesin') }}/${id}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                this.data = await res.json();
            } catch (e) {
                this.data = { error: 'Gagal memuat detail.' };
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
