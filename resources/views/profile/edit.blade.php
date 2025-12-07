<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Platform Donasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-md">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <h1 class="text-xl font-bold text-indigo-600">Platform Donasi</h1>

            <div class="flex gap-3">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- CONTENT WRAPPER --}}
    <div class="max-w-5xl mx-auto mt-8 px-4 pb-10">

        {{-- Header Profil --}}
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-8 rounded-xl shadow-lg text-white mb-8">
            <div class="flex items-center gap-6">
                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center text-indigo-600 text-4xl font-bold shadow-lg">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-indigo-100 mt-1">{{ $user->email }}</p>
                    <p class="text-indigo-200 text-sm mt-2">
                        Bergabung sejak {{ $user->created_at->format('d F Y') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Alert Success --}}
        @if(session('status') || session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('status') ?? session('success') }}
        </div>
        @endif

        {{-- Alert Error --}}
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid md:grid-cols-3 gap-6">
            
            {{-- Sidebar Stats --}}
            <div class="space-y-6">
                {{-- Statistik Donasi --}}
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Statistik Anda</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <span class="text-gray-700 font-medium">Total Donasi</span>
                            <span class="text-blue-600 font-bold text-xl">
                                {{ optional($user->donations)->count() ?? 0 }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <span class="text-gray-700 font-medium">Kampanye Dibuat</span>
                            <span class="text-green-600 font-bold text-xl">
                                {{ optional($user->campaigns)->count() ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Info Akun --}}
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Info Akun</h3>
                    
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-500">ID Pengguna</p>
                            <p class="font-mono text-gray-800">#{{ $user->id }}</p>
                        </div>
                        
                        <div>
                            <p class="text-gray-500">Status Verifikasi</p>
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                            </span>
                        </div>
                        
                        <div>
                            <p class="text-gray-500">Terakhir Update</p>
                            <p class="text-gray-800">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Content --}}
            <div class="md:col-span-2 space-y-6">

                {{-- Update Profil --}}
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h2 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Informasi Profil
                    </h2>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="font-medium text-gray-700 block mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                                   required>
                        </div>

                        <div>
                            <label class="font-medium text-gray-700 block mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                                   required>
                        </div>

                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-md hover:shadow-lg">
                            💾 Simpan Perubahan
                        </button>
                    </form>
                </div>

                {{-- Update Password --}}
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h2 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Ubah Password
                    </h2>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="font-medium text-gray-700 block mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                                required>
                        </div>

                        <div>
                            <label class="font-medium text-gray-700 block mb-2">Password Baru</label>
                            <input type="password" name="password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                                required>
                            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                        </div>

                        <div>
                            <label class="font-medium text-gray-700 block mb-2">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                                required>
                        </div>

                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-md hover:shadow-lg">
                            🔐 Perbarui Password
                        </button>
                    </form>
                </div>

                {{-- Delete Account --}}
                <div class="bg-white p-6 rounded-xl shadow-md border-2 border-red-200">
                    <h2 class="text-xl font-bold mb-4 text-red-600 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Zona Bahaya
                    </h2>

                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <p class="text-gray-700 text-sm">
                            ⚠️ <strong>Peringatan:</strong> Menghapus akun bersifat permanen dan tidak bisa dipulihkan. 
                            Semua data termasuk donasi dan kampanye Anda akan dihapus.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus akun?\nTindakan ini tidak dapat dibatalkan!\n\nKetik OK untuk melanjutkan.')"
                            class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium shadow-md hover:shadow-lg">
                            🗑️ Hapus Akun Permanen
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </div>

</body>
</html>