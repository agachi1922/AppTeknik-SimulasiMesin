<x-app-layout>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    {{-- Flash status --}}
    @if(session('status'))
      <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 font-semibold">
        {{ session('status') }}
      </div>
    @endif

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4">
      <div>
        <div class="text-xs text-slate-500 uppercase tracking-wide">
          {{ $machine->code }}
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-1">
          {{ $machine->name }}
        </h1>
        <p class="text-sm text-slate-500">
          {{ $machine->location ?? '-' }}
        </p>
      </div>

      <div class="flex items-center gap-2">
        <a href="{{ route('admin.factory.machines.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
          Kembali
        </a>

        {{-- ✅ Tombol CLOSE (muncul hanya kalau OPEN / IN PROGRESS) --}}
        @if(in_array($machine->status, ['open','in_progress']))
          <form method="POST" action="{{ route('admin.factory.machines.close', $machine) }}"
                onsubmit="return confirm('Yakin CLOSE alarm untuk mesin ini?');">
            @csrf
            <button type="submit"
              class="rounded-xl bg-emerald-600 text-white px-4 py-2 text-sm font-bold hover:bg-emerald-700">
              CLOSE
            </button>
          </form>
        @endif
      </div>
    </div>

    {{-- Status Card --}}
    @php
      $badgeClass = match($machine->status){
        'open' => 'bg-red-100 text-red-700',
        'in_progress' => 'bg-amber-100 text-amber-800',
        'closed' => 'bg-emerald-100 text-emerald-700',
        default => 'bg-slate-100 text-slate-700'
      };
    @endphp

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Status Saat Ini</div>
          <div class="mt-2">
            <span class="px-4 py-2 rounded-full text-sm font-bold {{ $badgeClass }}">
              {{ strtoupper(str_replace('_',' ', $machine->status)) }}
            </span>
          </div>
        </div>

        <div class="text-right text-sm text-slate-500">
          <div>Device ID</div>
          <div class="font-semibold text-slate-700">{{ $machine->esp_device_id }}</div>
        </div>
      </div>

      <div class="mt-6 text-sm text-slate-500">
        NFC UID:
        <div class="font-mono text-slate-700 mt-1">
          {{ $machine->nfc_uid }}
        </div>
      </div>
    </div>

    {{-- Alarm History --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <h2 class="text-lg font-bold text-slate-900 mb-4">
        Riwayat Alarm
      </h2>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="text-slate-500 border-b">
            <tr>
              <th class="text-left py-2">Opened</th>
              <th class="text-left py-2">Status</th>
              <th class="text-left py-2">Handled By</th>
              <th class="text-left py-2">In Progress</th>
              <th class="text-left py-2">Closed</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($alarms as $a)
              <tr>
                <td class="py-2">{{ optional($a->opened_at)->format('d M Y H:i') ?? '-' }}</td>
                <td class="py-2 font-semibold">{{ strtoupper(str_replace('_',' ', $a->status)) }}</td>
                <td class="py-2">{{ $a->handled_by_role ? strtoupper($a->handled_by_role) : '-' }}</td>
                <td class="py-2">{{ optional($a->in_progress_at)->format('d M Y H:i') ?? '-' }}</td>
                <td class="py-2">{{ optional($a->closed_at)->format('d M Y H:i') ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-4 text-center text-slate-500">
                  Belum ada riwayat alarm.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>

  </div>
</x-app-layout>
