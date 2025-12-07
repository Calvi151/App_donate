<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DonasiKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                
                {{-- Logo & Welcome --}}
                <div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        DonasiKu
                    </h1>
                    <p class="text-sm text-gray-600 mt-0.5">Halo, <span class="font-semibold">{{ auth()->user()->name ?? 'Pengguna' }}</span></p>
                </div>

                {{-- Navigation Menu --}}
                <div class="flex items-center gap-3">
                    
                    {{-- Profile Button --}}
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-2 px-4 py-2.5 rounded-lg font-medium text-gray-700 hover:bg-gray-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="hidden sm:inline">Profil</span>
                    </a>

                    {{-- Campaigns Button --}}
                    <a href="{{ route('campaigns.index') }}"
                       class="flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span class="hidden sm:inline">Semua Campaign</span>
                        <span class="sm:hidden">Campaign</span>
                    </a>

                    {{-- Logout Button --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-2 px-5 py-2.5 rounded-lg font-semibold bg-red-500 text-white shadow-md hover:bg-red-600 hover:shadow-lg hover:-translate-y-0.5 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="max-w-7xl mx-auto px-6 py-8">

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

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            {{-- Total Campaign --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-indigo-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide mb-2">Total Campaign</p>
                        <p class="text-4xl font-bold text-indigo-600">{{ $totalCampaign }}</p>
                        <p class="text-xs text-gray-400 mt-1">Campaign aktif</p>
                    </div>
                    <div class="bg-indigo-100 p-4 rounded-full">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Donasi --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-green-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide mb-2">Total Donasi</p>
                        <p class="text-4xl font-bold text-green-600">{{ number_format($totalDonasi, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Donasi Terakhir --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-purple-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide mb-2">Donasi Terakhir</p>
                        <p class="text-4xl font-bold text-purple-600">{{ number_format($donasiTerakhir, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">Transaksi terbaru</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Section Title --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Campaign Aktif</h2>
            <p class="text-gray-600">Daftar campaign yang sedang berjalan dan membutuhkan dukungan Anda</p>
        </div>

        {{-- Campaign List --}}
        @forelse($campaigns as $campaign)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden mb-6 hover:border-indigo-200">

            <div class="flex flex-col lg:flex-row">

                {{-- Campaign Image --}}
                @if($campaign->image)
                <div class="lg:w-1/3 h-56 lg:h-auto relative overflow-hidden">
                    <img src="{{ asset('storage/' . $campaign->image) }}"
                         alt="{{ $campaign->title }}"
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                    
                    {{-- Category Badge on Image --}}
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/95 backdrop-blur-sm text-indigo-700 px-4 py-2 rounded-full text-sm font-bold shadow-lg flex items-center gap-2">
                            <span class="text-lg">{{ $campaign->category->icon ?? '📋' }}</span>
                            {{ $campaign->category->name ?? 'Umum' }}
                        </span>
                    </div>
                </div>
                @else
                <div class="lg:w-1/3 h-56 lg:h-auto bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                    <span class="text-6xl">{{ $campaign->category->icon ?? '📋' }}</span>
                </div>
                @endif

                {{-- Campaign Details --}}
                <div class="flex-1 p-6 lg:p-8">

                    {{-- Title --}}
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 hover:text-indigo-600 transition">
                        {{ $campaign->title }}
                    </h3>

                    {{-- Description Preview --}}
                    @if($campaign->description)
                    <p class="text-gray-600 text-sm mb-5 line-clamp-2">
                        {{ Str::limit($campaign->description, 120) }}
                    </p>
                    @endif

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-3 gap-4 bg-gradient-to-br from-gray-50 to-indigo-50 p-5 rounded-xl mb-5 border border-gray-100">

                        <div class="text-center">
                            <p class="text-gray-500 text-xs font-semibold uppercase mb-1">Target</p>
                            <p class="text-base lg:text-lg font-bold text-gray-800">
                                Rp {{ number_format($campaign->target_amount / 1000, 0) }}K
                            </p>
                        </div>

                        <div class="text-center border-x border-gray-200">
                            <p class="text-gray-500 text-xs font-semibold uppercase mb-1">Terkumpul</p>
                            <p class="text-base lg:text-lg font-bold text-green-600">
                                Rp {{ number_format($campaign->current_amount / 1000, 0) }}K
                            </p>
                        </div>

                        <div class="text-center">
                            <p class="text-gray-500 text-xs font-semibold uppercase mb-1">Persentase</p>
                            <p class="text-base lg:text-lg font-bold text-indigo-600">
                                {{ $campaign->target_amount > 0 ? round(($campaign->current_amount / $campaign->target_amount) * 100, 1) : 0 }}%
                            </p>
                        </div>

                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-6">
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span class="font-medium">Progress Donasi</span>
                            <span class="font-semibold text-indigo-600">
                                {{ $campaign->target_amount > 0 ? round(($campaign->current_amount / $campaign->target_amount) * 100, 1) : 0 }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden shadow-inner">
                            <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 h-4 rounded-full transition-all duration-500 shadow-lg"
                                 style="width: {{ min(($campaign->current_amount / $campaign->target_amount) * 100, 100) }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('payments.create', ['campaign_id' => $campaign->id]) }}"
                           class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center px-6 py-3.5 rounded-xl font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Donasi Sekarang
                        </a>

                        <a href="{{ route('campaign.show', $campaign) }}"
                           class="flex-1 bg-gray-700 text-white text-center px-6 py-3.5 rounded-xl font-bold shadow-lg hover:bg-gray-800 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Detail Campaign
                        </a>

                    </div>

                </div>
            </div>

        </div>
        @empty
        {{-- Empty State --}}
        <div class="text-center py-20 bg-white rounded-2xl shadow-lg">
            <div class="mb-6">
                <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Campaign</h3>
            <p class="text-gray-500 text-lg mb-6">Saat ini belum ada campaign aktif yang tersedia</p>
            <a href="{{ route('campaigns.index') }}" 
               class="inline-block px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                Lihat Semua Campaign
            </a>
        </div>
        @endforelse

    </div>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="text-center text-gray-600">
                <p class="font-medium">© {{ date('Y') }} DonasiKu - Platform Donasi Indonesia</p>
                <p class="text-sm text-gray-500 mt-1">Berbagi Kebaikan, Wujudkan Harapan</p>
            </div>
        </div>
    </footer>

</body>
</html>