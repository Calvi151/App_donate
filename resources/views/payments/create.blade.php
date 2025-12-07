<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Metode Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen flex items-center justify-center p-6">

    <!-- Success Modal Overlay -->
    <div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition-opacity duration-300">
        <div id="modalContent" class="bg-white rounded-2xl p-8 max-w-md mx-4 text-center shadow-2xl transform transition-all duration-500 scale-95 opacity-0">
            <!-- Success Icon -->
            <div class="mb-4">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto transform transition-all duration-700 scale-0" id="checkIcon">
                    <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
            
            <!-- Success Message -->
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Donasi Berhasil!</h2>
            <p class="text-gray-600 mb-2">Terima kasih atas donasi Anda</p>
            <p class="text-sm text-gray-500 mb-6">Kode Pembayaran: <span id="paymentCode" class="font-mono font-bold text-indigo-600"></span></p>
            
            <!-- Confetti Emojis -->
            <div class="text-5xl mb-6 space-x-2">
                <span class="inline-block animate-bounce" style="animation-delay: 0s;">🎉</span>
                <span class="inline-block animate-bounce" style="animation-delay: 0.1s;">✨</span>
                <span class="inline-block animate-bounce" style="animation-delay: 0.2s;">💝</span>
                <span class="inline-block animate-bounce" style="animation-delay: 0.3s;">🎊</span>
            </div>
            
            <!-- Auto Redirect Info -->
            <p class="text-xs text-gray-400 mb-4">Redirect otomatis dalam <span id="countdown" class="font-bold">5</span> detik...</p>
            
            <!-- Button -->
            <button onclick="redirectNow()" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all duration-200 hover:-translate-y-1">
                Kembali ke Dashboard
            </button>
        </div>
    </div>

    <div class="bg-white w-full max-w-lg shadow-2xl rounded-2xl p-8">

        <!-- Judul -->
        <h1 class="text-3xl font-bold text-gray-800 mb-2 text-center">
            Pembayaran Donasi
        </h1>
        <p class="text-gray-600 text-center mb-6">{{ $campaign->title }}</p>

        <!-- Card Info Campaign -->
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-200 p-5 rounded-xl mb-6">
            <div class="flex justify-between items-center mb-3">
                <span class="text-sm text-gray-600">Campaign:</span>
                <span class="font-semibold text-gray-800">{{ $campaign->category->name ?? 'Umum' }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Target:</span>
                <span class="font-bold text-indigo-600">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('payments.store') }}" id="paymentForm">
            @csrf
            <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

            <!-- Input Jumlah Donasi -->
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Jumlah Donasi
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-500 font-semibold">Rp</span>
                    <input type="number" 
                           name="amount" 
                           id="amountInput"
                           class="w-full border border-gray-300 rounded-lg p-3 pl-12 focus:ring-2 focus:ring-indigo-500 focus:outline-none" 
                           placeholder="Masukkan jumlah"
                           min="10000"
                           required>
                </div>
                <p class="text-xs text-gray-500 mt-1">Minimal donasi Rp 10.000</p>
                @error('amount')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pesan (Opsional) -->
            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700">
                    Pesan (Opsional)
                </label>
                <textarea name="message" 
                          rows="3"
                          class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                          placeholder="Tulis pesan dukungan Anda..."></textarea>
            </div>

            <!-- Checkbox Anonim -->
            <div class="mb-6">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" 
                           name="is_anonymous" 
                           value="1"
                           class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Donasi sebagai anonim</span>
                </label>
            </div>

            <!-- Label Metode Pembayaran -->
            <label class="block mb-2 font-semibold text-gray-700">
                Pilih Metode Pembayaran
            </label>

            <!-- Dropdown -->
            <div class="relative mb-6">
                <select name="method"
                        id="methodSelect"
                        class="w-full border border-gray-300 rounded-lg p-3 appearance-none focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        required>
                    <option value="">-- Pilih Metode --</option>

                    <optgroup label="E-Wallet">
                        <option value="e_wallet">DANA / GoPay / OVO / ShopeePay</option>
                    </optgroup>

                    <optgroup label="Transfer Bank">
                        <option value="bank_transfer">Transfer Bank (BCA/BRI/Mandiri)</option>
                    </optgroup>

                    <optgroup label="Kartu Kredit">
                        <option value="credit_card">Kartu Kredit/Debit</option>
                    </optgroup>
                </select>

                <!-- Icon dropdown -->
                <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-500">
                    ▼
                </div>
            </div>

            <!-- Tombol -->
            <button type="submit" id="submitBtn"
                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:shadow-lg text-white font-semibold py-4 rounded-xl transition-all duration-200 hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed relative overflow-hidden">
                <span id="btnText">Konfirmasi Pembayaran</span>
                <span id="btnLoading" class="hidden">
                    <svg class="animate-spin h-5 w-5 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Memproses...
                </span>
            </button>

        </form>

        <!-- Back -->
        <a href="{{ route('dashboard') }}"
            class="block text-center text-sm text-gray-600 mt-6 hover:text-gray-800 font-medium transition-colors">
            ← Kembali ke Dashboard
        </a>
    </div>

    <script>
    // Saat tombol ditekan & form dikirim
    document.getElementById('paymentForm').addEventListener('submit', function() {
        showSuccessModal();
    });

    function showSuccessModal() {
        const modal      = document.getElementById('successModal');
        const modalBox   = document.getElementById('modalContent');
        const checkIcon  = document.getElementById('checkIcon');
        const countdownEl = document.getElementById('countdown');

        // Tampilkan modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        // Animasi modal
        setTimeout(() => {
            modalBox.classList.remove('scale-95', 'opacity-0');
            modalBox.classList.add('scale-100', 'opacity-100');
        }, 50);

        // Animasi ikon centang
        setTimeout(() => {
            checkIcon.classList.remove('scale-0');
            checkIcon.classList.add('scale-100');
        }, 300);

        // Mulai countdown redirect
        let seconds = 5;
        countdownEl.innerText = seconds;

        const timer = setInterval(() => {
            seconds--;
            countdownEl.innerText = seconds;

            if (seconds <= 0) {
                clearInterval(timer);
                window.location.href = "{{ route('dashboard') }}";
            }
        }, 1000);
    }
</script>

</body>
</html>