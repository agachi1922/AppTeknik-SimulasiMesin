<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Database Produksi</h1>
                <p class="text-slate-600 mt-1">Search, sort, dan kelola data produksi.</p>
            </div>

            @if(auth()->user()?->isAdmin())
                <a href="{{ route('admin.data.create') }}"
                   class="inline-flex items-center rounded-2xl bg-blue-900 text-white px-4 py-2 text-sm font-semibold hover:bg-blue-800">
                    + Tambah Data
                </a>
            @endif
        </div>

@if (session('success'))
    <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-green-700 text-sm">
        {{ session('success') }}
    </div>
@endif

        {{-- Filter Bar --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm">
            <form method="GET" action="{{ route('data.index') }}" class="flex flex-col md:flex-row gap-3 md:items-center">
                <div class="flex-1">
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari mesin / produk / bahan / warna / berat / keterangan…"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-blue-200"
                    />
                </div>

                <div class="flex gap-2">
                    <button class="rounded-2xl bg-blue-900 text-white px-4 py-3 text-sm font-semibold hover:bg-blue-800">
                        Search
                    </button>

                    <a href="{{ route('data.index') }}"
                       class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr class="text-left text-slate-600">
                            @php
                                function sort_link($label, $col, $sort, $dir, $q) {
                                    $newDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
                                    $icon = '';
                                    if ($sort === $col) $icon = $dir === 'asc' ? '↑' : '↓';
                                    $params = array_filter(['q'=>$q, 'sort'=>$col, 'dir'=>$newDir]);
                                    $url = route('data.index', $params);
                                    return "<a href=\"{$url}\" class=\"font-semibold hover:underline\">{$label} {$icon}</a>";
                                }
                            @endphp

                            <th class="px-5 py-4">{!! sort_link('Tanggal', 'created_at', $sort, $dir, $q) !!}</th>
                            <th class="px-5 py-4">{!! sort_link('Mesin', 'machine_nama', $sort, $dir, $q) !!}</th>
                            <th class="px-5 py-4">{!! sort_link('Nama Produk', 'nama_produk', $sort, $dir, $q) !!}</th>
                            <th class="px-5 py-4">{!! sort_link('Bahan', 'bahan', $sort, $dir, $q) !!}</th>
                            <th class="px-5 py-4">{!! sort_link('Warna', 'warna_produk', $sort, $dir, $q) !!}</th>
                            <th class="px-5 py-4">{!! sort_link('Berat', 'berat_produk', $sort, $dir, $q) !!}</th>
                            <th class="px-5 py-4">Keterangan</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        @forelse ($items as $row)
                        <tr class="hover:bg-slate-50">
                            {{-- Tanggal --}}
                            <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                {{ $row->created_at?->format('d M Y H:i') }}
                            </td>

                            {{-- Mesin --}}
                            <td class="px-5 py-4 font-semibold text-slate-900 whitespace-nowrap">
                                {{ $row->machine ? ($row->machine->kode.' — '.$row->machine->nama) : '-' }}
                            </td>

                            {{-- Nama Produk --}}
                            <td class="px-5 py-4 text-slate-700">
                                {{ $row->nama_produk ?? '-' }}
                            </td>

                            {{-- Bahan --}}
                            <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                {{ $row->bahan ?? '-' }}
                            </td>

                            {{-- Warna --}}
                            <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                {{ $row->warna_produk ?? '-' }}
                            </td>

                            {{-- Berat --}}
                            <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                {{ $row->berat_produk ?? '-' }}
                            </td>

                            {{-- Keterangan --}}
                            <td class="px-5 py-4 text-slate-700 max-w-[360px]">
                                <div class="line-clamp-2">
                                    {{ $row->keterangan ?? '-' }}
                                </div>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2 whitespace-nowrap">
                                    <a href="{{ route('admin.data.edit', $row) }}"
                                       class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.data.destroy', $row) }}"
                                          onsubmit="return confirm('Hapus data ini?')">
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
                                <td colspan="8" class="px-5 py-10 text-center text-slate-600">
                                    Data kosong. Klik <span class="font-semibold">Tambah Data</span> untuk mulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-4 py-4 border-t border-slate-200">
                {{ $items->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
