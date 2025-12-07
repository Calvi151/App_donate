<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $campaign->title }} - DonasiKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Back Button -->
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
            ← Kembali ke Dashboard
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Campaign Header -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
                    <span class="bg-indigo-100 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-semibold inline-block mb-4">
                        {{ $campaign->category->icon ?? '📋' }} {{ $campaign->category->name ?? 'Umum' }}
                    </span>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $campaign->title }}</h1>
                    
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span>👤 {{ $campaign->user->name ?? 'Anonymous' }}</span>
                        <span>📅 {{ $campaign->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                <!-- Campaign Image -->
                <div class="bg-white rounded-2xl shadow-lg mb-6 overflow-hidden">
                   <img 
                        src="{{ asset('storage/' . $campaign->image) }}" 
                        class="w-full rounded-lg"
                    />
                </div>

                <!-- Campaign Description -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Deskripsi Campaign</h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($campaign->description)) !!}
                    </div>
                </div>

                <!-- Donations List -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Donatur Terbaru</h2>
                    
                    @forelse($campaign->donations()->latest()->take(10)->get() as $donation)
                    <div class="flex items-center justify-between py-4 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                <span class="text-indigo-600 font-bold">{{ substr($donation->user->name ?? 'A', 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $donation->user->name ?? 'Anonim' }}</p>
                                <p class="text-sm text-gray-500">{{ $donation->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="font-bold text-green-600">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                    </div>
                    @empty
                    <p class="text-center text-gray-500 py-8">Belum ada donasi</p>
                    @endforelse
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Donation Stats -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 sticky top-6">
                    <div class="mb-6">
                        <p class="text-sm text-gray-500 mb-2">Terkumpul</p>
                        <p class="text-3xl font-bold text-green-600">
                            Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            dari target Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-6">
                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden mb-2">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-3 rounded-full" 
                                 style="width: {{ ($campaign->target_amount > 0) ? min(100, ($campaign->current_amount / $campaign->target_amount) * 100) : 0 }}%">
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 font-semibold">
                            {{ ($campaign->target_amount > 0) ? min(100, round(($campaign->current_amount / $campaign->target_amount) * 100, 1)) : 0 }}% tercapai
                        </p>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4 mb-6 pt-6 border-t">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-indigo-600">{{ $totalDonors }}</p>
                            <p class="text-sm text-gray-500">Donatur</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-purple-600">{{ $campaign->donations()->count() }}</p>
                            <p class="text-sm text-gray-500">Donasi</p>
                        </div>
                    </div>

                    <!-- Donate Button -->
                   <a href="{{ route('payments.create', ['campaign_id' => $campaign->id]) }}" 
                class="w-full block text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    Donasi Sekarang
                </a>
                 </div>
            </div>
        </div>
    </div>
</body>
</html>