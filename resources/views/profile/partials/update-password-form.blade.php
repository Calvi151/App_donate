<section class="space-y-6">

```
<header>
    <h2 class="text-2xl font-bold text-gray-900">
        Ubah Password
    </h2>
    <p class="text-gray-600 mt-2">
        Gunakan password yang kuat untuk menjaga keamanan akun Anda.
    </p>
</header>

<form method="POST" action="{{ route('password.update') }}" class="space-y-5">
    @csrf
    @method('PUT')

    <!-- Current Password -->
    <div class="flex flex-col gap-1">
        <label for="current_password" class="font-medium text-gray-800">Password Saat Ini</label>
        <input
            id="current_password"
            name="current_password"
            type="password"
            autocomplete="current-password"
            class="border rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
        >
        @error('current_password')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- New Password -->
    <div class="flex flex-col gap-1">
        <label for="password" class="font-medium text-gray-800">Password Baru</label>
        <input
            id="password"
            name="password"
            type="password"
            autocomplete="new-password"
            class="border rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
        >
        @error('password')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="flex flex-col gap-1">
        <label for="password_confirmation" class="font-medium text-gray-800">Konfirmasi Password</label>
        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            autocomplete="new-password"
            class="border rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
        >
        @error('password_confirmation')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- Button -->
    <div class="flex items-center gap-4 mt-4">
        <button
            type="submit"
            class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-semibold shadow hover:bg-indigo-700 transition">
            Simpan Perubahan
        </button>

        @if (session('status') === 'password-updated')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm text-gray-600"
            >
                Password berhasil diupdate.
            </p>
        @endif
    </div>

</form>
```

</section>
