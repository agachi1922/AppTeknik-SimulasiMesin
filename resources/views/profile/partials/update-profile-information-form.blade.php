<form method="post" action="{{ route('profile.update') }}" class="space-y-5">
    @csrf
    @method('patch')

    <div>
        <label class="text-sm font-semibold text-slate-700">Nama</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $user->name) }}"
            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3
                   focus:outline-none focus:ring-2 focus:ring-blue-200"
            required
        />
    </div>

    <div>
        <label class="text-sm font-semibold text-slate-700">Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3
                   focus:outline-none focus:ring-2 focus:ring-blue-200"
            required
        />
    </div>

    <button
        class="inline-flex rounded-2xl bg-blue-900 text-white px-5 py-3
               text-sm font-semibold hover:bg-blue-800">
        Simpan
    </button>
</form>
