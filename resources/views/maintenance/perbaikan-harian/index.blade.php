<x-app-layout>
  <div
    x-data="repairModal()"
    x-cloak
    class="max-w-7xl mx-auto px-4 sm:px-6 py-2 space-y-6"
  >

    {{-- TOAST --}}
    <div
      x-show="toast.show"
      x-transition.opacity
      class="rounded-2xl border px-5 py-4 flex items-start justify-between"
      :class="toast.type === 'success'
        ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
        : 'border-rose-200 bg-rose-50 text-rose-800'"
    >
      <div class="font-semibold" x-text="toast.message"></div>
      <button
        type="button"
        @click="toast.show = false"
        class="ml-4 font-bold"
        :class="toast.type === 'success' ? 'text-emerald-600 hover:text-emerald-800' : 'text-rose-600 hover:text-rose-800'"
      >✕</button>
    </div>

    @if (session('status'))
      <div x-init="notify(@js(session('status')), 'success')"></div>
    @endif

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Maintenance • Perbaikan Harian</h1>
        <p class="text-sm text-slate-500">Ada sparepart + breakdown + downtime (MTTR/MTBF).</p>
      </div>
        <button
          type="button"
          @click="openCreate()"
          class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800"
        >
          + Tambah Perbaikan
        </button>
    </div>

    {{-- FILTER --}}
    <form method="GET"
          class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm
                 grid grid-cols-1 sm:grid-cols-5 gap-3">

      <div class="sm:col-span-2">
        <label class="text-xs font-semibold text-slate-600">Cari</label>
        <input name="q" value="{{ $q }}"
               placeholder="Cari permasalahan / perbaikan / PIC / sparepart..."
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $qTanggal }}"
               class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Mesin</label>
        <select name="mesin_id"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          @foreach($mesins as $m)
            <option value="{{ $m->id }}" @selected($qMesin == $m->id)>
              {{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-xs font-semibold text-slate-600">Breakdown</label>
        <select name="breakdown"
                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
          <option value="">Semua</option>
          <option value="1" @selected($qBreakdown === '1')>Ya</option>
          <option value="0" @selected($qBreakdown === '0')>Tidak</option>
        </select>
      </div>

      {{-- BUTTON --}}
      <div class="sm:col-span-5 flex justify-end gap-2 pt-1">
        <a href="{{ route('maintenance.perbaikan-harian.index') }}"
           class="rounded-xl bg-white border border-slate-200 px-4 py-2
                  text-sm font-semibold hover:bg-slate-50">
          Reset
        </a>

        <button
          class="rounded-xl bg-slate-900 text-white px-4 py-2
                 text-sm font-semibold hover:bg-slate-800">
          Filter
        </button>
      </div>
    </form>

{{-- TABLE (Desktop) + CARD (Mobile) --}}
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

  {{-- ✅ MOBILE: Card list --}}
  <div class="md:hidden divide-y divide-slate-100">
    @forelse($logs as $l)
      <div class="p-4" data-row-id="{{ $l->id }}">
        <div class="flex items-start justify-between gap-3">
          <div class="font-bold text-slate-900">
            {{ $l->mesin?->kode ?? '-' }}
          </div>
          <div class="text-xs font-semibold text-slate-600">
            {{ $l->tanggal?->format('d/m/Y') }}
          </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">Shift</div>
            <div class="text-slate-900 font-bold mt-0.5">{{ $l->shift ?? '-' }}</div>
        </div>

        <div class="mt-2 text-sm text-slate-700">
          {{ \Illuminate\Support\Str::limit($l->permasalahan, 120) }}
        </div>

        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
          <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">PIC</div>
            <div class="text-slate-900 font-bold mt-0.5">{{ $l->pic ?? '-' }}</div>
          </div>

          <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">Downtime</div>
            <div class="text-slate-900 font-bold mt-0.5">
              {{ $l->downtime_minutes !== null ? ($l->downtime_minutes.' menit') : '-' }}
            </div>
          </div>

          <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">Breakdown</div>
            <div class="mt-0.5">
              @if($l->is_breakdown)
                <span class="inline-flex px-2 py-1 rounded-lg text-[11px] font-bold bg-red-50 text-red-700 border border-red-200">YA</span>
              @else
                <span class="inline-flex px-2 py-1 rounded-lg text-[11px] font-bold bg-slate-50 text-slate-700 border border-slate-200">TIDAK</span>
              @endif
            </div>
          </div>

          <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="text-slate-500 font-semibold">Waktu Input</div>
            <div class="text-slate-900 font-bold mt-0.5">
              {{ optional($l->updated_at ?? $l->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i') }}
            </div>
          </div>
        </div>

        <div class="mt-4 flex justify-end">
          <button
            type="button"
            @click="openDetail({{ $l->id }})"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold hover:bg-slate-50">
            Detail
          </button>
        </div>
      </div>
    @empty
      <div class="px-5 py-10 text-center text-slate-500">Belum ada data.</div>
    @endforelse
  </div>

  {{-- ✅ DESKTOP: Table --}}
  <div class="hidden md:block overflow-x-auto">

      @php
        $currentSort = request('sort', 'tanggal');
        $currentDir = request('dir', 'desc');

        function sort_url($column) {
            $currentSort = request('sort', 'tanggal');
            $currentDir = request('dir', 'desc');

            $dir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';

            return request()->fullUrlWithQuery([
                'sort' => $column,
                'dir' => $dir,
                'page' => 1,
            ]);
        }

        function sort_icon($column) {
            $currentSort = request('sort', 'tanggal');
            $currentDir = request('dir', 'desc');

            if ($currentSort !== $column) {
                return '↕';
            }

            return $currentDir === 'asc' ? '↑' : '↓';
        }
    @endphp

    <table class="w-full text-sm min-w-[980px]">
        <thead class="bg-slate-50 text-slate-700">
            <tr>
                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('tanggal') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Tanggal
                        <span class="text-xs">{{ sort_icon('tanggal') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('shift') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Shift
                        <span class="text-xs">{{ sort_icon('shift') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('mesin') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Mesin
                        <span class="text-xs">{{ sort_icon('mesin') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold">
                    <a href="{{ sort_url('permasalahan') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Permasalahan
                        <span class="text-xs">{{ sort_icon('permasalahan') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('pic') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        PIC
                        <span class="text-xs">{{ sort_icon('pic') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('breakdown') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Breakdown
                        <span class="text-xs">{{ sort_icon('breakdown') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('downtime') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Downtime
                        <span class="text-xs">{{ sort_icon('downtime') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-left font-bold whitespace-nowrap">
                    <a href="{{ sort_url('waktu') }}" class="inline-flex items-center gap-2 hover:text-slate-900">
                        Waktu Input
                        <span class="text-xs">{{ sort_icon('waktu') }}</span>
                    </a>
                </th>

                <th class="px-5 py-3 text-right font-bold whitespace-nowrap">Aksi</th>
            </tr>
        </thead>

      <tbody id="repairTbody" class="divide-y divide-slate-100">
        @forelse($logs as $l)
          <tr data-row-id="{{ $l->id }}" class="hover:bg-slate-50">
            <td data-col="tanggal" class="px-5 py-3 font-semibold whitespace-nowrap">
              {{ $l->tanggal?->format('d/m/Y') }}
            </td>

            <td data-col="shift" class="px-5 py-3 whitespace-nowrap">
                {{ $l->shift ?? '-' }}
            </td>

            <td data-col="mesin" class="px-5 py-3 whitespace-nowrap">
              {{ $l->mesin?->kode ?? '-' }}
            </td>

            <td data-col="permasalahan" class="px-5 py-3 text-slate-700">
              {{ \Illuminate\Support\Str::limit($l->permasalahan, 70) }}
            </td>

            <td data-col="pic" class="px-5 py-3 whitespace-nowrap">
              {{ $l->pic ?? '-' }}
            </td>

            <td data-col="breakdown" class="px-5 py-3 whitespace-nowrap">
              @if($l->is_breakdown)
                <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-red-50 text-red-700 border border-red-200">YA</span>
              @else
                <span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200">TIDAK</span>
              @endif
            </td>

            <td data-col="downtime" class="px-5 py-3 whitespace-nowrap">
              {{ $l->downtime_minutes !== null ? ($l->downtime_minutes.' menit') : '-' }}
            </td>

            <td data-col="waktu" class="px-5 py-3 whitespace-nowrap">
              <div class="text-xs font-semibold text-slate-800">
                {{ optional($l->updated_at ?? $l->created_at)->timezone('Asia/Jakarta')->format('d/m/y H:i') }}
              </div>
            </td>

            <td class="px-5 py-3 text-right whitespace-nowrap">
              <button
                type="button"
                @click="openDetail({{ $l->id }})"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                Detail
              </button>
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="px-5 py-10 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="px-5 py-4 border-t border-slate-200">
    {{ $logs->links() }}
  </div>
</div>

    {{-- ================= MODAL DETAIL + EDIT ================= --}}
    <div x-show="open" class="fixed inset-0 z-[9999]" x-trap.noscroll="open" @keydown.escape.window="close()">
      {{-- backdrop (lebih gelap) --}}
      <div class="absolute inset-0 bg-slate-950/70" @click="close()" x-transition.opacity></div>

      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden" x-transition.scale>

          {{-- header --}}
          <div class="flex items-center justify-between px-6 py-4 border-b bg-slate-50">
            <div>
              <h2 class="text-lg font-extrabold text-slate-900">
                <span x-show="mode==='view'">Detail Perbaikan Harian</span>
                <span x-show="mode==='edit'">Edit Perbaikan Harian</span>
              </h2>
              <p class="text-xs text-slate-500" x-text="meta"></p>
            </div>

            <button type="button" @click="close()"
                    class="px-3 py-1 rounded-xl border text-sm font-semibold hover:bg-white">
              Tutup
            </button>
          </div>

          {{-- body --}}
          <div class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">

            {{-- VIEW --}}
            <template x-if="mode==='view'">
              <div class="space-y-6">

                <div class="md:col-span-3 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">

                  <div class="md:col-span-1 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">Shift</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900" x-text="form.shift || '-'"></div>
                  </div>

                  <div class="md:col-span-2 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">PIC</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900" x-text="form.pic || '-'"></div>
                  </div>

                  <div class="md:col-span-4 bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">Sparepart</div>
                    <div class="mt-2 text-sm font-semibold text-slate-900 whitespace-pre-line" x-text="form.sparepart || '-'"></div>
                  </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="text-sm font-extrabold text-slate-900 mb-2">Permasalahan</div>
                  <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line" x-text="form.permasalahan || '-'"></div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="text-sm font-extrabold text-slate-900 mb-2">Perbaikan</div>
                  <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-sm whitespace-pre-line" x-text="form.perbaikan || '-'"></div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                  <div class="flex items-center justify-between gap-4">
                    <div>
                      <div class="text-sm font-bold text-slate-800">Breakdown</div>
                      <div class="mt-1 text-sm" x-text="form.is_breakdown ? 'YA' : 'TIDAK'"></div>
                    </div>
                    <div>
                      <div class="text-sm font-bold text-slate-800">Downtime</div>
                      <div class="mt-1 text-sm" x-text="(form.downtime_minutes ?? '-') + (form.downtime_minutes !== null ? ' menit' : '')"></div>
                    </div>
                    <div class="text-right">
                      <div class="text-sm font-bold text-slate-800">Start / End</div>
                      <div class="mt-1 text-sm text-slate-600" x-text="(form.downtime_start || '-') + ' → ' + (form.downtime_end || '-')"></div>
                    </div>
                  </div>
                </div>

                <div class="flex items-center justify-between gap-2">
                  <button
                    type="button"
                    @click="deleteLog()"
                    class="rounded-xl border border-rose-200 bg-rose-50 text-rose-700 px-5 py-2 text-sm font-semibold hover:bg-rose-100"
                  >
                    Delete
                  </button>

                  <div class="flex justify-end gap-2">
                    <button type="button" @click="mode='edit'"
                      class="rounded-xl bg-slate-900 text-white px-5 py-2 text-sm font-semibold hover:bg-slate-800">
                      Edit
                    </button>

                    <a :href="printUrl" target="_blank"
                      class="rounded-xl border border-slate-200 bg-white px-5 py-2 text-sm font-semibold hover:bg-slate-50">
                      Print
                    </a>
                  </div>
                </div>

              </div>
            </template>

            {{-- EDIT --}}
            <template x-if="mode==='edit'">
              <form @submit.prevent="submit" class="space-y-6">

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="text-sm font-semibold text-slate-700">Tanggal</label>
                    <input type="date" x-model="form.tanggal"
                           class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                 <div>
                    <label class="text-sm font-semibold text-slate-700">Shift</label>
                    <select x-model="form.shift"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="">Pilih Shift</option>
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                    </select>
                </div>

                  <div>
                    <label class="text-sm font-semibold text-slate-700">Mesin</label>
                    <select x-model="form.mesin_id"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                      <option value="">- pilih mesin -</option>
                      @foreach($mesins as $m)
                        <option value="{{ $m->id }}">{{ $m->kode }}{{ $m->nama ? ' — '.$m->nama : '' }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div>
                    <label class="text-sm font-semibold text-slate-700">PIC</label>
                    <input x-model="form.pic" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                  <div>
                    <label class="text-sm font-semibold text-slate-700">Sparepart</label>
                    <input x-model="form.sparepart" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                  </div>

                  <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-slate-700">Permasalahan</label>
                    <textarea x-model="form.permasalahan" rows="4"
                              class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                  </div>

                  <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-slate-700">Perbaikan</label>
                    <textarea x-model="form.perbaikan" rows="4"
                              class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                  </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
                  <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800">
                    <input type="checkbox" x-model="form.is_breakdown">
                    Breakdown Mesin
                  </label>

                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                      <label class="text-sm font-semibold text-slate-700">Downtime Start</label>
                      <input type="datetime-local" x-model="form.downtime_start" @change="calcDowntime()"
                             class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                      <label class="text-sm font-semibold text-slate-700">Downtime End</label>
                      <input type="datetime-local" x-model="form.downtime_end" @change="calcDowntime()"
                             class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                      <label class="text-sm font-semibold text-slate-700">Downtime (menit)</label>
                      <input readonly :value="form.downtime_minutes ?? ''"
                             class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm">
                    </div>
                  </div>
                </div>

                <div class="flex justify-end gap-2">
                  <button type="button" @click="mode='view'"
                          class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                    Batal
                  </button>

                  <button type="submit"
                          class="rounded-xl bg-slate-900 text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-800">
                    Update
                  </button>
                </div>

              </form>
            </template>

          </div>
        </div>
      </div>
    </div>

    {{-- ================= MODAL CREATE ================= --}}
    <div x-show="createOpen" class="fixed inset-0 z-[9999]" x-trap.noscroll="createOpen">
      <div class="absolute inset-0 bg-slate-950/70" @click="closeCreate()" x-transition.opacity></div>

      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden" x-transition.scale>

          {{-- Header --}}
          <div class="flex items-center justify-between px-6 py-4 border-b bg-slate-50">
            <div>
              <h2 class="text-lg font-extrabold">Tambah Perbaikan Harian</h2>
              <p class="text-xs text-slate-500">Input laporan perbaikan mesin</p>
            </div>
            <button @click="closeCreate()" class="px-3 py-1 rounded-xl border text-sm">Tutup</button>
          </div>

          {{-- Body --}}
          <form @submit.prevent="submitCreate" class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-semibold">Tanggal</label>
                <input type="date" x-model="createForm.tanggal"
                       class="mt-2 w-full rounded-xl border px-3 py-2">
              </div>

            <div>
                <label class="text-sm font-semibold">Shift</label>
                <select x-model="createForm.shift"
                        class="mt-2 w-full rounded-xl border px-3 py-2">
                    <option value="">Pilih Shift</option>
                    <option value="I">I</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                    <option value="IV">IV</option>
                </select>
            </div>

              <div>
                <label class="text-sm font-semibold">Mesin</label>
                <select x-model="createForm.mesin_id"
                        class="mt-2 w-full rounded-xl border px-3 py-2">
                  <option value="">- pilih mesin -</option>
                  @foreach($mesins as $m)
                    <option value="{{ $m->id }}">{{ $m->kode }} — {{ $m->nama }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="text-sm font-semibold">PIC</label>
                <input x-model="createForm.pic" class="mt-2 w-full rounded-xl border px-3 py-2">
              </div>

              <div>
                <label class="text-sm font-semibold">Sparepart</label>
                <input x-model="createForm.sparepart" class="mt-2 w-full rounded-xl border px-3 py-2">
              </div>
            </div>

            <div>
              <label class="text-sm font-semibold">Permasalahan</label>
              <textarea x-model="createForm.permasalahan" rows="4"
                        class="mt-2 w-full rounded-xl border px-3 py-2"></textarea>
            </div>

            <div>
              <label class="text-sm font-semibold">Perbaikan</label>
              <textarea x-model="createForm.perbaikan" rows="4"
                        class="mt-2 w-full rounded-xl border px-3 py-2"></textarea>
            </div>

            <div class="border-t pt-4 space-y-3">
              <label class="inline-flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" x-model="createForm.is_breakdown">
                Breakdown Mesin
              </label>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <input type="datetime-local" x-model="createForm.downtime_start"
                       class="rounded-xl border px-3 py-2">
                <input type="datetime-local" x-model="createForm.downtime_end"
                       class="rounded-xl border px-3 py-2">
                <input readonly :value="createForm.downtime_minutes ?? ''"
                       class="rounded-xl border bg-slate-100 px-3 py-2">
              </div>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t">
              <button type="button" @click="closeCreate()"
                      class="rounded-xl border px-4 py-2">Batal</button>
              <button type="submit"
                      class="rounded-xl bg-slate-900 text-white px-5 py-2 font-semibold">
                Simpan
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>

  </div>

     <script>
    function repairModal() {
      const csrf = () => document.querySelector('meta[name=csrf-token]')?.content || '';

      const toYMD = (d) => {
        try {
          if (typeof d === 'string') return d.slice(0, 10);
          return new Date(d).toISOString().slice(0, 10);
        } catch (e) { return ''; }
      };

      const ymdToDMY = (ymd) => {
        if (!ymd) return '-';
        const s = String(ymd).slice(0, 10);
        const p = s.split('-');
        if (p.length !== 3) return '-';
        return `${p[2]}/${p[1]}/${p[0]}`;
      };

      const limitText = (t, n = 70) => {
        const s = String(t || '');
        return s.length > n ? s.slice(0, n) + '…' : s;
      };

      const escapeHtml = (s) => {
        return String(s ?? '')
          .replaceAll('&', '&amp;')
          .replaceAll('<', '&lt;')
          .replaceAll('>', '&gt;')
          .replaceAll('"', '&quot;')
          .replaceAll("'", '&#039;');
      };

      const badgeBreakdownHtml = (isBreakdown, mobile = false) => {
        if (isBreakdown) {
          return mobile
            ? `<span class="inline-flex px-2 py-1 rounded-lg text-[11px] font-bold bg-red-50 text-red-700 border border-red-200">YA</span>`
            : `<span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-red-50 text-red-700 border border-red-200">YA</span>`;
        }

        return mobile
          ? `<span class="inline-flex px-2 py-1 rounded-lg text-[11px] font-bold bg-slate-50 text-slate-700 border border-slate-200">TIDAK</span>`
          : `<span class="inline-flex px-2 py-1 rounded-lg text-xs font-bold bg-slate-50 text-slate-700 border border-slate-200">TIDAK</span>`;
      };

      const nowWaktuView = () => {
        const d = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const dd = pad(d.getDate());
        const mm = pad(d.getMonth() + 1);
        const yy = String(d.getFullYear()).slice(-2);
        const HH = pad(d.getHours());
        const ii = pad(d.getMinutes());
        return `${dd}/${mm}/${yy} ${HH}:${ii}`;
      };

      return {
        open: false,
        createOpen: false,
        mode: 'view',
        id: null,
        meta: '',
        printUrl: null,
        mesinKode: '-',

        form: {
          tanggal: '',
          shift: '',
          mesin_id: '',
          pic: '',
          sparepart: '',
          permasalahan: '',
          perbaikan: '',
          is_breakdown: false,
          downtime_start: null,
          downtime_end: null,
          downtime_minutes: null,
        },

        createForm: {
          tanggal: toYMD(new Date()),
          shift: '',
          mesin_id: '',
          pic: '',
          sparepart: '',
          permasalahan: '',
          perbaikan: '',
          is_breakdown: false,
          downtime_start: null,
          downtime_end: null,
          downtime_minutes: null,
        },

        toast: {
          show: false,
          message: '',
          type: 'success',
          timer: null
        },

        notify(message, type = 'success', duration = 3000) {
          this.toast.type = type;
          this.toast.message = message;
          this.toast.show = true;

          if (this.toast.timer) clearTimeout(this.toast.timer);
          this.toast.timer = setTimeout(() => {
            this.toast.show = false;
          }, duration);
        },

        getMesinLabelFromSelect(mesinId) {
          try {
            const allSelects = document.querySelectorAll('select');
            for (const sel of allSelects) {
              const opt = sel.querySelector(`option[value="${mesinId}"]`);
              if (opt) return (opt.textContent || '').trim() || '-';
            }
          } catch (e) {}
          return '-';
        },

        patchRowUI(id, payload) {
          if (!id) return;

          const nodes = document.querySelectorAll(`[data-row-id="${id}"]`);
          if (!nodes.length) return;

          const tanggalView = ymdToDMY(toYMD(payload.tanggal));
          const shift = payload.shift || '-';
          const mesinLabel = payload.mesin_label || '-';
          const pic = (payload.pic || '').trim() || '-';
          const downtime = payload.downtime_minutes !== null && payload.downtime_minutes !== ''
            ? `${payload.downtime_minutes} menit`
            : '-';
          const waktuView = payload.waktu_view || nowWaktuView();

          nodes.forEach((node) => {
            // DESKTOP TABLE
            if (node.tagName === 'TR') {
              const colTanggal = node.querySelector('[data-col="tanggal"]');
              const colShift = node.querySelector('[data-col="shift"]');
              const colMesin = node.querySelector('[data-col="mesin"]');
              const colPerm = node.querySelector('[data-col="permasalahan"]');
              const colPic = node.querySelector('[data-col="pic"]');
              const colBreak = node.querySelector('[data-col="breakdown"]');
              const colDown = node.querySelector('[data-col="downtime"]');
              const colWaktu = node.querySelector('[data-col="waktu"]');

              if (colTanggal) colTanggal.textContent = tanggalView;
              if (colShift) colShift.textContent = shift;
              if (colMesin) colMesin.textContent = mesinLabel;
              if (colPerm) colPerm.textContent = limitText(payload.permasalahan || '', 70);
              if (colPic) colPic.textContent = pic;
              if (colBreak) colBreak.innerHTML = badgeBreakdownHtml(!!payload.is_breakdown, false);
              if (colDown) colDown.textContent = downtime;
              if (colWaktu) {
                colWaktu.innerHTML = `<div class="text-xs font-semibold text-slate-800">${escapeHtml(waktuView)}</div>`;
              }
            }

            // MOBILE CARD
            if (node.tagName === 'DIV') {
              const top = node.querySelector('.flex.items-start.justify-between.gap-3');
              if (top) {
                const mesinEl = top.children[0];
                const tanggalEl = top.children[1];
                if (mesinEl) mesinEl.textContent = mesinLabel;
                if (tanggalEl) tanggalEl.textContent = tanggalView;
              }

              const shiftBlock = node.children[1];
              if (shiftBlock) {
                const shiftVal = shiftBlock.querySelector('.text-slate-900.font-bold.mt-0\\.5');
                if (shiftVal) shiftVal.textContent = shift;
              }

              const problemEl = node.querySelector('.mt-2.text-sm.text-slate-700');
              if (problemEl) {
                problemEl.textContent = limitText(payload.permasalahan || '', 120);
              }

              const blocks = node.querySelectorAll('.mt-3.grid.grid-cols-2.gap-2.text-xs > div');

              if (blocks[0]) {
                const val = blocks[0].querySelector('.text-slate-900.font-bold.mt-0\\.5');
                if (val) val.textContent = pic;
              }

              if (blocks[1]) {
                const val = blocks[1].querySelector('.text-slate-900.font-bold.mt-0\\.5');
                if (val) val.textContent = downtime;
              }

              if (blocks[2]) {
                const val = blocks[2].querySelector('.mt-0\\.5');
                if (val) val.innerHTML = badgeBreakdownHtml(!!payload.is_breakdown, true);
              }

              if (blocks[3]) {
                const val = blocks[3].querySelector('.text-slate-900.font-bold.mt-0\\.5');
                if (val) val.textContent = waktuView;
              }
            }
          });
        },

        prependRowUI(row) {
          const tbody = document.getElementById('repairTbody');
          if (!tbody || !row?.id) return;

          if (document.querySelector(`tr[data-row-id="${row.id}"]`)) return;

          const tr = document.createElement('tr');
          tr.className = 'hover:bg-slate-50';
          tr.setAttribute('data-row-id', row.id);

          const mesinLabel = row.mesin_label || '-';
          const waktuView = row.waktu_view || nowWaktuView();

          tr.innerHTML = `
            <td data-col="tanggal" class="px-5 py-3 font-semibold whitespace-nowrap">${escapeHtml(ymdToDMY(row.tanggal))}</td>
            <td data-col="shift" class="px-5 py-3 whitespace-nowrap">${escapeHtml(row.shift || '-')}</td>
            <td data-col="mesin" class="px-5 py-3 whitespace-nowrap">${escapeHtml(mesinLabel)}</td>
            <td data-col="permasalahan" class="px-5 py-3 text-slate-700">${escapeHtml(limitText(row.permasalahan || '', 70))}</td>
            <td data-col="pic" class="px-5 py-3 whitespace-nowrap">${escapeHtml((row.pic || '').trim() || '-')}</td>
            <td data-col="breakdown" class="px-5 py-3 whitespace-nowrap">${badgeBreakdownHtml(!!row.is_breakdown, false)}</td>
            <td data-col="downtime" class="px-5 py-3 whitespace-nowrap">${row.downtime_minutes !== null && row.downtime_minutes !== '' ? escapeHtml(row.downtime_minutes + ' menit') : '-'}</td>
            <td data-col="waktu" class="px-5 py-3 whitespace-nowrap"><div class="text-xs font-semibold text-slate-800">${escapeHtml(waktuView)}</div></td>
            <td class="px-5 py-3 text-right whitespace-nowrap">
              <button type="button"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">
                Detail
              </button>
            </td>
          `;

          tr.querySelector('button')?.addEventListener('click', () => this.openDetail(row.id));
          tbody.prepend(tr);
        },

        removeRowUI(id) {
          document.querySelectorAll(`[data-row-id="${id}"]`).forEach(el => el.remove());
        },

        calcDowntime(which = 'edit') {
          const f = which === 'create' ? this.createForm : this.form;

          if (!f.downtime_start || !f.downtime_end) {
            f.downtime_minutes = null;
            return;
          }

          const s = new Date(f.downtime_start);
          const e = new Date(f.downtime_end);

          f.downtime_minutes = e > s ? Math.round((e - s) / 60000) : null;
        },

        async openDetail(id) {
          try {
            const res = await fetch(`/maintenance/laporan-perbaikan-harian/${id}/json`, {
              headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('Fetch error');

            const d = await res.json();

            this.id = id;
            this.printUrl = `/maintenance/laporan-perbaikan-harian/${id}/print`;

            const mesinKode = (d.mesin && typeof d.mesin === 'object')
              ? (d.mesin.kode ?? '-')
              : '-';
            this.mesinKode = mesinKode;

            this.form = {
              tanggal: toYMD(d.tanggal ?? ''),
              shift: d.shift ?? '',
              mesin_id: (d.mesin_id ?? '') + '',
              pic: d.pic ?? '',
              sparepart: d.sparepart ?? '',
              permasalahan: d.permasalahan ?? '',
              perbaikan: d.perbaikan ?? '',
              is_breakdown: !!d.is_breakdown,
              downtime_start: d.downtime_start ?? null,
              downtime_end: d.downtime_end ?? null,
              downtime_minutes: d.downtime_minutes ?? null,
            };

            this.meta = `${this.form.tanggal || '-'} • Mesin: ${this.mesinKode || '-'}`;
            this.mode = 'view';
            this.open = true;

          } catch (e) {
            this.notify('Gagal memuat detail perbaikan.', 'error');
          }
        },

        openCreate() {
          this.createForm = {
            tanggal: toYMD(new Date()),
            shift: '',
            mesin_id: '',
            pic: '',
            sparepart: '',
            permasalahan: '',
            perbaikan: '',
            is_breakdown: false,
            downtime_start: null,
            downtime_end: null,
            downtime_minutes: null,
          };
          this.createOpen = true;
        },

        closeCreate() {
          this.createOpen = false;
        },

        close() {
          this.open = false;
          this.mode = 'view';
          this.id = null;
          this.meta = '';
          this.printUrl = null;
          this.mesinKode = '-';
        },

        async submit() {
          if (!this.id) return;

          try {
            this.calcDowntime('edit');

            const res = await fetch(`/maintenance/laporan-perbaikan-harian/${this.id}`, {
              method: 'PUT',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf(),
                'Accept': 'application/json',
              },
              body: JSON.stringify(this.form)
            });

            const json = await res.json().catch(() => null);

            if (res.status === 422) {
              const first = Object.values(json?.errors || {})[0]?.[0] || 'Validasi gagal';
              this.notify(first, 'error');
              return;
            }

            if (!res.ok || !json?.ok) {
              throw new Error(json?.message || `Update gagal (HTTP ${res.status})`);
            }

            const updated = json?.data || {};
            const mesinLabel = updated.mesin_label || json?.mesin_label || this.getMesinLabelFromSelect(this.form.mesin_id);

            this.patchRowUI(this.id, {
              ...this.form,
              ...updated,
              mesin_label: mesinLabel,
              waktu_view: json?.waktu_view || nowWaktuView(),
            });

            this.meta = `${this.form.tanggal || '-'} • Mesin: ${mesinLabel || '-'}`;
            this.mode = 'view';

            this.notify(json?.message || 'Perbaikan harian berhasil diperbarui.', 'success');
          } catch (e) {
            this.notify(e.message || 'Update gagal. Cek route / server.', 'error');
          }
        },

        async submitCreate() {
          try {
            this.calcDowntime('create');

            const res = await fetch(`/maintenance/laporan-perbaikan-harian`, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf(),
                'Accept': 'application/json',
              },
              body: JSON.stringify(this.createForm)
            });

            const json = await res.json().catch(() => null);

            if (res.status === 422) {
              const first = Object.values(json?.errors || {})[0]?.[0] || 'Validasi gagal';
              this.notify(first, 'error');
              return;
            }

            if (!res.ok || !json?.ok) {
              throw new Error(json?.message || `Gagal simpan (HTTP ${res.status})`);
            }

            const mesinLabel = this.getMesinLabelFromSelect(this.createForm.mesin_id);
            const row = json?.data || {
              id: json?.id,
              tanggal: this.createForm.tanggal,
              shift: this.createForm.shift,
              mesin_label: mesinLabel,
              permasalahan: this.createForm.permasalahan,
              pic: this.createForm.pic,
              is_breakdown: this.createForm.is_breakdown,
              downtime_minutes: this.createForm.downtime_minutes,
              waktu_view: nowWaktuView(),
            };

            if (row?.id) {
              if (!row.mesin_label) row.mesin_label = mesinLabel;
              if (!row.waktu_view) row.waktu_view = nowWaktuView();
              if (!row.shift) row.shift = this.createForm.shift;
              this.prependRowUI(row);
            }

            this.closeCreate();
            this.notify('Perbaikan harian berhasil ditambahkan.', 'success');
          } catch (e) {
            this.notify(e.message || 'Gagal menyimpan data.', 'error');
          }
        },

        async deleteLog() {
          if (!this.id) return;
          if (!confirm('Yakin mau hapus data perbaikan harian ini?')) return;

          try {
            const res = await fetch(`/maintenance/laporan-perbaikan-harian/${this.id}`, {
              method: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': csrf(),
                'Accept': 'application/json',
              },
            });

            const json = await res.json().catch(() => null);

            if (!res.ok || !json?.ok) {
              throw new Error(json?.message || `Gagal hapus (HTTP ${res.status})`);
            }

            const deletedId = this.id;
            this.close();
            this.removeRowUI(deletedId);
            this.notify('Data perbaikan harian berhasil dihapus.', 'success');
          } catch (e) {
            this.notify(e.message || 'Delete gagal. Cek route / server.', 'error');
          }
        },
      };
    }
    </script>

</x-app-layout>
