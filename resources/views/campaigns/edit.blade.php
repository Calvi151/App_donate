<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Campaign - DonasiKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                
                {{-- Logo --}}
                <div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        DonasiKu
                    </h1>
                    <p class="text-sm text-gray-600 mt-0.5">Edit Campaign</p>
                </div>

                {{-- Navigation --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('campaigns.index') }}"
                       class="flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Semua Campaign
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="max-w-5xl mx-auto px-6 py-8">

        {{-- Alert Messages --}}
        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-md">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-md">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header --}}
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6">
                <h2 class="text-3xl font-bold text-white flex items-center gap-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Campaign
                </h2>
                <p class="text-indigo-100 mt-2">Perbarui informasi campaign Anda</p>
            </div>

            {{-- Current Image Preview --}}
            @if($campaign->image)
            <div class="px-8 pt-8">
                <label class="block text-sm font-bold text-gray-700 mb-3">Gambar Saat Ini</label>
                <div class="relative inline-block">
                    <img src="{{ asset('storage/' . $campaign->image) }}" 
                         alt="Current campaign image"
                         class="w-full max-w-md h-64 object-cover rounded-xl shadow-lg border-4 border-gray-200">
                    <div class="absolute top-3 right-3 bg-white px-3 py-1.5 rounded-full shadow-lg">
                        <span class="text-sm font-semibold text-gray-700">Preview</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('campaigns.update', $campaign) }}" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-bold text-gray-700 mb-2">
                        Judul Campaign <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           value="{{ old('title', $campaign->title) }}"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('title') border-red-500 @enderror" 
                           placeholder="Contoh: Bantu Pendidikan Anak Kurang Mampu"
                           required>
                    @error('title')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-bold text-gray-700 mb-2">
                        Deskripsi Campaign <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="6"
                              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('description') border-red-500 @enderror" 
                              placeholder="Jelaskan detail campaign Anda, tujuan, dan dampak yang ingin dicapai..."
                              required>{{ old('description', $campaign->description) }}</textarea>
                    @error('description')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">Minimal 50 karakter. Jelaskan campaign Anda secara detail.</p>
                </div>

                {{-- Target Amount & Category --}}
                <div class="grid md:grid-cols-2 gap-6">
                    
                    {{-- Target Amount --}}
                    <div>
                        <label for="target_amount" class="block text-sm font-bold text-gray-700 mb-2">
                            Target Donasi (Rp) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-3.5 text-gray-500 font-semibold">Rp</span>
                            <input type="number" 
                                   name="target_amount" 
                                   id="target_amount" 
                                   value="{{ old('target_amount', $campaign->target_amount) }}"
                                   class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('target_amount') border-red-500 @enderror" 
                                   placeholder="1000000"
                                   min="100000"
                                   required>
                        </div>
                        @error('target_amount')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-gray-500 mt-2">Minimal Rp 100.000</p>
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="category_id" class="block text-sm font-bold text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" 
                                id="category_id"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('category_id') border-red-500 @enderror"
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                    {{ old('category_id', $campaign->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Image Upload --}}
                <div>
                    <label for="image" class="block text-sm font-bold text-gray-700 mb-2">
                        Ganti Gambar Campaign
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 hover:border-indigo-400 transition">
                        <div class="flex flex-col items-center justify-center text-center">
                            <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <input type="file" 
                                   name="image" 
                                   id="image" 
                                   accept="image/*"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer @error('image') border-red-500 @enderror">
                            <p class="text-xs text-gray-500 mt-2">PNG, JPG, JPEG (Max. 2MB)</p>
                        </div>
                    </div>
                    @error('image')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">
                        💡 <strong>Tips:</strong> Kosongkan jika tidak ingin mengubah gambar
                    </p>
                </div>

                {{-- End Date --}}
                <div>
                    <label for="end_date" class="block text-sm font-bold text-gray-700 mb-2">
                        Tanggal Berakhir <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="end_date" 
                           id="end_date" 
                           value="{{ old('end_date', $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '') }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('end_date') border-red-500 @enderror"
                           required>
                    @error('end_date')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">Campaign akan otomatis berakhir pada tanggal ini</p>
                </div>

                {{-- Campaign Stats --}}
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl p-6 border border-indigo-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Statistik Campaign Saat Ini
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <p class="text-sm text-gray-600 mb-1">Dana Terkumpul</p>
                            <p class="text-2xl font-bold text-green-600">
                                Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <p class="text-sm text-gray-600 mb-1">Total Donatur</p>
                            <p class="text-2xl font-bold text-blue-600">
                                {{ $campaign->donations->count() ?? 0 }} Orang
                            </p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <p class="text-sm text-gray-600 mb-1">Progress</p>
                            <p class="text-2xl font-bold text-purple-600">
                                {{ $campaign->target_amount > 0 ? round(($campaign->current_amount / $campaign->target_amount) * 100, 1) : 0 }}%
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t-2 border-gray-200">
                    
                    <button type="submit"
                            class="flex-1 flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('campaign.show', $campaign) }}"
                       class="flex-1 flex items-center justify-center gap-2 px-8 py-4 bg-gray-600 text-white rounded-xl font-bold shadow-lg hover:bg-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batal
                    </a>

                </div>

            </form>

            {{-- Delete Section --}}
            <div class="border-t-2 border-gray-200 p-8 bg-red-50">
                <div class="max-w-3xl">
                    <h3 class="text-xl font-bold text-red-600 mb-2 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Zona Bahaya
                    </h3>
                    <p class="text-gray-700 mb-4">
                        Menghapus campaign bersifat permanen dan tidak dapat dibatalkan. Semua data donasi terkait campaign ini akan ikut terhapus.
                    </p>
                    <form method="POST" action="{{ route('campaigns.destroy', $campaign) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus campaign ini?\nSemua data donasi akan ikut terhapus!\n\nTindakan ini TIDAK DAPAT dibatalkan!')"
                                class="flex items-center gap-2 px-6 py-3 bg-red-600 text-white rounded-lg font-bold shadow-lg hover:bg-red-700 hover:shadow-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus Campaign Permanen
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="text-center text-gray-600">
                <p class="font-medium">© {{ date('Y') }} DonasiKu - Platform Donasi Indonesia</p>
            </div>
        </div>
    </footer>

</body>
</html>