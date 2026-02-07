<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Mesin</h1>
            <p class="text-slate-600 mt-1">Informasi mesin produksi (read-only).</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr class="text-left">
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Nama</th>
                        <th class="px-5 py-4">Lokasi</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($machines as $m)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $m->kode }}</td>
                            <td class="px-5 py-4">{{ $m->nama }}</td>
                            <td class="px-5 py-4">{{ $m->lokasi ?? '-' }}</td>
                            <td class="px-5 py-4">
                                <span class="text-xs px-3 py-1 rounded-full {{ $m->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $m->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('mesin.show', $m) }}"
                                   class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold hover:bg-slate-50">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-600">
            <span class="font-semibold">Note:</span> Operator hanya dapat melihat data mesin.
        </div>

    </div>
</x-app-layout>
