<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800">Ticket Teknik</h1>
                <p class="text-sm text-slate-500">Monitoring panggilan teknisi dari mesin/selector (ESP32).</p>
            </div>

            <form method="GET" class="flex gap-2">
                <input name="q" value="{{ $q }}" placeholder="Cari ticket / kode mesin..."
                       class="w-64 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30"/>
                <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">
                    Cari
                </button>
            </form>
        </div>

        @if(session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.tickets.index', ['status'=>'OPEN','q'=>$q]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold border {{ $status==='OPEN'?'bg-blue-600 text-white border-blue-600':'bg-white text-slate-700 border-slate-200' }}">
                OPEN ({{ $counts['OPEN'] }})
            </a>
            <a href="{{ route('admin.tickets.index', ['status'=>'IN_PROGRESS','q'=>$q]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold border {{ $status==='IN_PROGRESS'?'bg-blue-600 text-white border-blue-600':'bg-white text-slate-700 border-slate-200' }}">
                IN PROGRESS ({{ $counts['IN_PROGRESS'] }})
            </a>
            <a href="{{ route('admin.tickets.index', ['status'=>'DONE','q'=>$q]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold border {{ $status==='DONE'?'bg-blue-600 text-white border-blue-600':'bg-white text-slate-700 border-slate-200' }}">
                DONE ({{ $counts['DONE'] }})
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left px-4 py-3">Ticket</th>
                    <th class="text-left px-4 py-3">Mesin</th>
                    <th class="text-left px-4 py-3">Lokasi</th>
                    <th class="text-left px-4 py-3">Deskripsi</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-right px-4 py-3">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($tickets as $t)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $t->ticket_no }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-800">{{ $t->machine->nama ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $t->machine->kode ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $t->machine->lokasi ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $t->description }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                {{ $t->status==='OPEN'?'bg-rose-100 text-rose-700':'' }}
                                {{ $t->status==='IN_PROGRESS'?'bg-amber-100 text-amber-800':'' }}
                                {{ $t->status==='DONE'?'bg-emerald-100 text-emerald-800':'' }}
                            ">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                          <div class="inline-flex gap-2">

                            @if($t->status==='OPEN')
                              <form method="POST" action="{{ route('admin.tickets.take',$t) }}">
                                @csrf
                                <button class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800">
                                  Ambil
                                </button>
                              </form>
                            @elseif($t->status==='IN_PROGRESS')
                              <form method="POST" action="{{ route('admin.tickets.done',$t) }}">
                                @csrf
                                <button class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                  Selesai
                                </button>
                              </form>
                            @endif

                          </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada ticket pada status ini.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $tickets->links() }}
        </div>

    </div>
</x-app-layout>

<script>
    setInterval(() => {
        window.location.reload();
    }, 10000); // 10 detik
</script>
