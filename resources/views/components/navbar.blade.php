<nav class="bg-blue-950 text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between">

            {{-- LEFT: Logo + Menu --}}
            <div class="flex items-center gap-8">
                <a href="{{ auth()->user()?->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                    class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white grid place-items-center overflow-hidden">
                        <img
                            src="{{ asset('logo asia.png') }}"
                            alt="Asia Plastik"
                            class="h-7 w-auto object-contain"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                        >

                        <div class="hidden w-full h-full bg-white/10 place-items-center font-bold text-blue-900">
                            A
                        </div>
                    </div>

                    <div class="leading-tight">
                        <div class="font-bold">Asia Plastik</div>
                        <div class="text-xs text-blue-100">APP Teknik</div>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-2">
                    @php
                        $linkClass = "px-3 py-2 rounded-xl text-sm font-semibold hover:bg-white/10 transition";
                        $activeClass = "bg-white/10";
                    @endphp

                    <a href="{{ auth()->user()?->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                       class="{{ $linkClass }} {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? $activeClass : '' }}">
                        Home
                    </a>

                    <a href="{{ route('data.index') }}"
                       class="{{ $linkClass }} {{ request()->routeIs('data.*') ? $activeClass : '' }}">
                        Database
                    </a>

                    {{-- Admin dropdown (khusus admin) --}}
                    @if(auth()->user()?->isAdmin())
                        <div x-data="{ open:false }" class="relative">
                            <button
                                @click="open = !open"
                                @click.outside="open = false"
                                class="{{ $linkClass }} flex items-center gap-2"
                            >
                                Admin
                                <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div
                                x-show="open"
                                x-transition.origin.top.left
                                x-cloak
                                class="absolute left-0 mt-2 w-56 bg-white text-slate-800 rounded-2xl shadow-xl border border-slate-200 overflow-hidden"
                            >
                                <a href="{{ route('admin.mesin.index') }}"
                                   class="block px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                                    Master Mesin
                                </a>

                                <a href="{{ route('data.index') }}"
                                   class="block px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                                    Data Produksi
                                </a>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- RIGHT: Profile dropdown --}}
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
                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                        Edit Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- MOBILE MENU (simple) --}}
    <div class="md:hidden border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 py-3 flex gap-2">

            <a href="{{ auth()->user()?->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
               class="px-3 py-2 rounded-xl text-sm font-semibold bg-white/10">
                Home
            </a>

            <a href="{{ route('data.index') }}"
               class="px-3 py-2 rounded-xl text-sm font-semibold hover:bg-white/10">
                Database
            </a>

            @if(auth()->user()?->isAdmin())
                <a href="{{ route('admin.mesin.index') }}"
                   class="px-3 py-2 rounded-xl text-sm font-semibold hover:bg-white/10">
                    Admin
                </a>
            @endif
        </div>
    </div>
</nav>
