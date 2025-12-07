<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Campaign - DonasiKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex justify-center items-start pt-10">

<div class="w-full max-w-lg bg-white p-8 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Tambah Campaign Baru</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg border border-green-300">
            <strong>✓</strong> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg border border-red-300">
            <strong>✗</strong> {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('campaigns.store') }}" enctype="multipart/form-data" class="space-y-4" id="campaignForm">
        @csrf

        <div>
            <label class="font-semibold text-gray-700">Kategori Campaign <span class="text-red-500">*</span></label>
            <select name="category_id" required
                    class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="font-semibold text-gray-700">Judul Campaign <span class="text-red-500">*</span></label>
            <input type="text" name="title" required value="{{ old('title') }}"
                   class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   placeholder="Contoh: Bantu Anak Yatim untuk Sekolah">
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="font-semibold text-gray-700">Deskripsi <span class="text-red-500">*</span></label>
            <textarea name="description" required rows="4"
                      class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Jelaskan detail campaign Anda...">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="font-semibold text-gray-700">Target Donasi (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="target_amount" required value="{{ old('target_amount') }}" min="1"
                   class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   placeholder="1000000">
            @error('target_amount')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="font-semibold text-gray-700">Gambar Campaign (Opsional)</label>
            <input type="file" name="image" accept="image/*" id="imageInput"
                   class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, GIF (Max: 2MB)</p>
            @error('image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
            
            <!-- Preview Gambar -->
            <div id="imagePreview" class="mt-3 hidden">
                <img id="preview" src="" alt="Preview" class="max-h-48 rounded-lg border">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('campaigns.index') }}" 
               class="flex-1 text-center bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 rounded-lg font-bold transition">
                Batal
            </a>
            <button type="submit" id="submitBtn"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-bold transition">
                Tambah Campaign
            </button>
        </div>
    </form>
</div>

<!-- Modal Konfirmasi -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4 shadow-2xl">
        <div class="text-center mb-4">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-3">
                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Konfirmasi Campaign</h3>
        </div>
        <p class="text-gray-600 mb-6 text-center">Apakah Anda yakin ingin menambahkan campaign ini?</p>
        <div class="flex gap-3">
            <button id="cancelBtn" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold transition">
                Batal
            </button>
            <button id="confirmBtn" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold transition">
                Ya, Tambahkan
            </button>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 shadow-2xl">
        <div class="flex items-center gap-3">
            <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-lg font-semibold">Menyimpan campaign...</p>
        </div>
    </div>
</div>

<script>
    const form = document.getElementById('campaignForm');
    const modal = document.getElementById('confirmModal');
    const confirmBtn = document.getElementById('confirmBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const submitBtn = document.getElementById('submitBtn');
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const preview = document.getElementById('preview');

    let formSubmitted = false;

    // Preview gambar
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                imagePreview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.classList.add('hidden');
        }
    });

    // Intercept form submission
    form.addEventListener('submit', function(e) {
        if (!formSubmitted) {
            e.preventDefault();
            
            // Validasi form
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            modal.classList.remove('hidden');
        }
    });

    // Confirm button
    confirmBtn.addEventListener('click', function() {
        modal.classList.add('hidden');
        loadingOverlay.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
        formSubmitted = true;
        form.submit();
    });

    // Cancel button
    cancelBtn.addEventListener('click', function() {
        modal.classList.add('hidden');
    });

    // Close modal on outside click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Close modal dengan ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            modal.classList.add('hidden');
        }
    });
</script>

</body>
</html>