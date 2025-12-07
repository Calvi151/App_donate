<section class="space-y-6">

```
<header>
    <h2 class="text-2xl font-bold text-gray-900">
        Informasi Profil
    </h2>
    <p class="mt-1 text-gray-600">
        Perbarui nama dan email akun Anda.
    </p>
</header>

<form id="send-verification" method="POST" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="POST" action="{{ route('profile.update') }}" class="space-y-5 mt-6">
    @csrf
    @method('PATCH')

    <!-- NAME -->
    <div class="flex flex-col gap-1">
        <label class="font-medium text-gray-800" for="name">Nama</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $user->name) }}"
            class="border rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
            required
            autofocus
        >
        @error('name')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <!-- EMAIL -->
    <div class="flex flex-col gap-1">
        <label class="font-medium text-gray-800" for="email">Email</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email', $user->email) }}"
            class="border rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
            required
        >
        @error('email')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2">
                <p class="text-sm text-gray-700">
                    Email Anda belum diverifikasi.
                    <button
                        form="send-verification"
                        class="underline text-indigo-600 hover:text-indigo-800"
                    >
                        Klik untuk mengirim ulang verifikasi.
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm text-green-600 font-semibold">
                        Link verifikasi baru telah dikirim ke email Anda.
                    </p>
                @endif
            </div>
        @endif
    </div>

    <!-- BUTTON -->
    <div class="flex items-center gap-4 mt-4">
        <button
            type="submit"
            class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-semibold shadow hover:bg-indigo-700 transition"
        >
            Simpan Perubahan
        </button>

        @if (session('status') === 'profile-updated')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm text-gray-600"
            >
                Profil berhasil diperbarui.
            </p>
        @endif
    </div>

</form>
```

</section>
