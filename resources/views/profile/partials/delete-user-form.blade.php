<section class="space-y-6">

```
<header>
    <h2 class="text-2xl font-bold text-red-600">
        Hapus Akun
    </h2>
    <p class="text-gray-600 mt-1">
        Menghapus akun adalah tindakan permanen. Semua data Anda akan hilang selamanya.
    </p>
</header>

<button
    x-data
    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    class="px-5 py-2 bg-red-600 text-white rounded-xl font-semibold shadow hover:bg-red-700 transition"
>
    Hapus Akun
</button>

<x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
    <form method="POST" action="{{ route('profile.destroy') }}" class="p-6 space-y-5">
        @csrf
        @method('DELETE')

        <h2 class="text-xl font-semibold text-gray-800">
            Apakah Anda yakin ingin menghapus akun?
        </h2>

        <p class="text-gray-600 text-sm leading-relaxed">
            Tindakan ini tidak dapat dibatalkan. Masukkan password Anda untuk mengonfirmasi penghapusan akun.
        </p>

        <!-- Password -->
        <div class="flex flex-col gap-1 mt-3">
            <label for="password" class="font-medium text-gray-800">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                placeholder="Masukkan password"
                class="border rounded-xl px-4 py-2 focus:ring-red-500 focus:ring-2 outline-none"
            >
            @error('password')
                <p class="text-red-600 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="px-5 py-2 rounded-xl border border-gray-300 font-medium hover:bg-gray-100 transition"
            >
                Batal
            </button>

            <button
                type="submit"
                class="px-5 py-2 bg-red-600 text-white rounded-xl font-semibold shadow hover:bg-red-700 transition"
            >
                Hapus Akun
            </button>
        </div>
    </form>
</x-modal>
```

</section>
