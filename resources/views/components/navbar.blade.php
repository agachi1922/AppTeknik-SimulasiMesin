<nav class="bg-blue-950 text-white border-b border-white/10">
  @php
    use Illuminate\Support\Facades\Route;

    $linkBase = "px-3 py-2 rounded-xl text-sm font-semibold hover:bg-white/10 transition inline-flex items-center gap-2";
    $active   = "bg-white/10";
    $ddPanel  = "absolute left-0 mt-2 w-60 bg-white text-slate-800 rounded-2xl shadow-xl border border-slate-200 overflow-hidden";
    $ddItem   = "block px-4 py-3 text-sm font-semibold hover:bg-slate-50";
    $isAdmin  = auth()->user()?->isAdmin();

    $isActive = fn($pattern) => request()->routeIs($pattern) ? $active : '';

    $href = function (string $name, string $fallback = '#') {
      return Route::has($name) ? route($name) : $fallback;
    };
  @endphp

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="h-16 flex items-center justify-between">

      {{-- LEFT --}}
      <div class="flex items-center gap-8">

        {{-- Brand --}}
        <a href="{{ $isAdmin ? $href('admin.dashboard') : $href('dashboard') }}"
           class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-white grid place-items-center overflow-hidden">
            <img
              src="{{ asset('logo asia.png') }}"
              alt="Asia Plastik"
              class="h-7 w-auto object-contain"
              onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
            >
            <div class="hidden w-full h-full bg-white/10 place-items-center font-bold text-blue-900">A</div>
          </div>

          <div class="leading-tight">
            <div class="font-bold">Asia Plastik</div>
            <div class="text-xs text-blue-100">APP Teknik</div>
          </div>
        </a>

        {{-- Desktop Menu --}}
        <div class="hidden md:flex items-center gap-2">

          {{-- Home --}}
          <a href="{{ $isAdmin ? $href('admin.dashboard') : $href('dashboard') }}"
             class="{{ $linkBase }} {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? $active : '' }}">
            Home
          </a>

          {{-- ✅ Mesin Pabrik --}}
          <a href="{{ $isAdmin ? $href('admin.factory.machines.index') : $href('factory.machines.index') }}"
            class="{{ $linkBase }} {{ $isAdmin ? $isActive('admin.factory.machines.*') : $isActive('factory.machines.*') }}">
            Mesin Pabrik
          </a>


          {{-- TEKNISI --}}
          <div x-data="{ open:false }" class="relative">
            <button @click="open = !open" @click.outside="open = false"
                    class="{{ $linkBase }} {{ $isActive('teknisi.*') }}"
                    type="button">
              Teknisi
              <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <div x-show="open" x-transition.origin.top.left x-cloak class="{{ $ddPanel }}">
              <a href="{{ $href('teknisi.laporan-harian.index') }}" class="{{ $ddItem }}">
                Laporan Harian Pemeriksaan Mesin
              </a>
              <a href="{{ $href('teknisi.troubleshooting.index') }}" class="{{ $ddItem }}">
                Laporan Troubleshooting
              </a>
            </div>
          </div>

          {{-- MAINTENANCE --}}
          <div x-data="{ open:false }" class="relative">
            <button @click="open = !open" @click.outside="open = false"
                    class="{{ $linkBase }} {{ $isActive('maintenance.*') }}"
                    type="button">
              Maintenance
              <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <div x-show="open" x-transition.origin.top.left x-cloak class="{{ $ddPanel }}">
              <a href="{{ $href('maintenance.perbaikan-harian.index') }}" class="{{ $ddItem }}">
                Laporan Perbaikan Harian Maintenance
              </a>
              <a href="{{ $href('maintenance.suhu.index') }}" class="{{ $ddItem }}">
                Laporan Suhu Mesin
              </a>
              <a href="{{ $href('maintenance.dashboard.index') }}" class="{{ $ddItem }}">
                Dashboard Preventive
              </a>
            </div>
          </div>

          {{-- ADMIN --}}
          @if($isAdmin)
            <div x-data="{ open:false }" class="relative">
              <button @click="open = !open" @click.outside="open = false"
                      class="{{ $linkBase }} {{ $isActive('admin.*') }}"
                      type="button">
                Admin
                <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>

              <div x-show="open" x-transition.origin.top.left x-cloak class="{{ $ddPanel }}">
                <a href="{{ $href('admin.mesin.index') }}" class="{{ $ddItem }}">Master Mesin</a>
                <a href="{{ $href('data.index') }}" class="{{ $ddItem }}">Data Produksi</a>
              </div>
            </div>
          @endif

        </div>
      </div>

      {{-- RIGHT PROFILE --}}
      <div x-data="{ open:false }" class="relative">
        <button @click="open=!open" @click.outside="open=false"
                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/10 transition">
          <div class="w-9 h-9 rounded-full bg-white/10 grid place-items-center font-bold">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
          </div>
          <div class="hidden sm:block text-left">
            <div class="text-sm font-bold leading-4">{{ Auth::user()->name }}</div>
            <div class="text-xs text-blue-100">{{ Auth::user()->email }}</div>
          </div>
          <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <div x-show="open" x-cloak
             class="absolute right-0 mt-2 w-56 bg-white text-slate-800 rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
          <a href="{{ $href('profile.edit') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-slate-50">
            Edit Profile
          </a>
          <form method="POST" action="{{ $href('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-3 text-sm font-semibold hover:bg-slate-50">
              Logout
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>

  {{-- MOBILE --}}
  <div class="md:hidden border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-2">

      <div class="flex gap-2 flex-wrap">
        <a href="{{ $isAdmin ? $href('admin.dashboard') : $href('dashboard') }}"
           class="px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'bg-white/10' : 'hover:bg-white/10' }}">
          Home
        </a>

        <div x-data="{ open:false }" class="w-full">
          <button @click="open=!open" type="button"
                  class="w-full px-3 py-2 rounded-xl text-sm font-semibold hover:bg-white/10 flex items-center justify-between">
            Menu & Modul
            <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <div x-show="open" x-cloak class="mt-2 rounded-2xl border border-white/10 overflow-hidden">

            {{-- ✅ Mesin Pabrik --}}
            <a href="{{ $isAdmin ? $href('admin.factory.machines.index') : $href('factory.machines.index') }}"
              class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
              Mesin Pabrik
            </a>


            <div class="h-px bg-white/10"></div>

            {{-- Teknisi --}}
            <a href="{{ $href('teknisi.laporan-harian.index') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
              Teknisi • Laporan Harian
            </a>
            <a href="{{ $href('teknisi.troubleshooting.index') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
              Teknisi • Troubleshooting
            </a>

            <div class="h-px bg-white/10"></div>

            {{-- Maintenance --}}
            <a href="{{ $href('maintenance.perbaikan-harian.index') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
              Maintenance • Perbaikan Harian
            </a>
            <a href="{{ $href('maintenance.suhu.index') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
              Maintenance • Suhu Mesin
            </a>
            <a href="{{ $href('maintenance.dashboard.index') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
              Maintenance • Dashboard Preventive
            </a>

            @if($isAdmin)
              <div class="h-px bg-white/10"></div>
              <a href="{{ $href('admin.mesin.index') }}" class="block px-4 py-3 text-sm font-semibold hover:bg-white/10">
                Admin • Master Mesin
              </a>
            @endif

          </div>
        </div>
      </div>

    </div>
  </div>
</nav>
