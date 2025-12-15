<form method="post" action="{{ route('profile.destroy') }}">
    @csrf
    @method('delete')

    <input type="password" name="password"
        placeholder="Masukkan password untuk konfirmasi"
        class="w-full rounded-2xl border border-red-300 px-4 py-3 mb-4"
        required>

    <button
        class="w-full rounded-2xl bg-red-600 text-white px-5 py-3
               text-sm font-semibold hover:bg-red-700">
        Hapus Akun
    </button>
</form>
