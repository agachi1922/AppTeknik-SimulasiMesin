<div class="p-6">
  {{-- Header --}}
  <div class="flex items-start justify-between gap-4">
    <div>
      <div class="text-xs text-slate-500 uppercase tracking-wide">
        {{ $machine->kode ?? '-' }}
      </div>
      <h2 class="text-xl font-extrabold text-slate-900 mt-1">
        {{ $machine->nama ?? '-' }}
      </h2>
      <p class="text-sm text-slate-500">
        {{ $machine->lokasi ?? '-' }}
      </p>
    </div>

    <button type="button" data-modal-close
      class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold hover:bg-slate-50">
      Tutup ✕
    </button>
  </div>

  @php
    $status = $machine->alarm_state ?? 'closed';
    $badgeClass = match($status){
      'open' => 'bg-red-100 text-red-700',
      'in_progress' => 'bg-amber-100 text-amber-800',
      'closed' => 'bg-emerald-100 text-emerald-700',
      default => 'bg-slate-100 text-slate-700'
    };
  @endphp

  {{-- Status card --}}
  <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex items-center justify-between gap-4">
      <div>
        <div class="text-sm text-slate-500">Status Saat Ini</div>
        <div class="mt-2">
          <span class="px-4 py-2 rounded-full text-sm font-bold {{ $badgeClass }}">
            {{ strtoupper(str_replace('_',' ', $status)) }}
          </span>
        </div>
      </div>

      <div class="text-right text-sm text-slate-500">
        <div>Device ID</div>
        <div class="font-semibold text-slate-700">{{ $machine->esp_device_id ?? '-' }}</div>
      </div>
    </div>

    <div class="mt-4 text-sm text-slate-500">
      NFC UID:
      <div class="font-mono text-slate-700 mt-1">
        {{ $machine->nfc_uid ?? '-' }}
      </div>
    </div>
  </div>

  {{-- History --}}
  <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <h3 class="text-base font-bold text-slate-900 mb-3">Riwayat Alarm</h3>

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
              <td class="py-2">{{ optional($a->opened_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}</td>
              <td class="py-2 font-semibold">{{ strtoupper(str_replace('_',' ', $a->status ?? '-')) }}</td>
              <td class="py-2">{{ $a->handled_by_role ? strtoupper($a->handled_by_role) : '-' }}</td>
              <td class="py-2">{{ optional($a->in_progress_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}</td>
              <td class="py-2">{{ optional($a->closed_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}</td>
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

  {{-- Actions --}}
  <div class="mt-6 flex items-center justify-end gap-2">
    <form method="POST" action="{{ route('admin.machines.alarm.on', $machine) }}">
      @csrf
      <button type="submit" class="px-4 py-2 rounded-xl text-sm font-bold bg-rose-600 text-white hover:bg-rose-700">
        Alarm ON
      </button>
    </form>

    <form method="POST" action="{{ route('admin.machines.alarm.off', $machine) }}">
      @csrf
      <button type="submit" class="px-4 py-2 rounded-xl text-sm font-bold bg-slate-900 text-white hover:bg-slate-800">
        Alarm OFF
      </button>
    </form>
  </div>
</div>
