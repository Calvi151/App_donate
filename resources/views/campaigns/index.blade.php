{{-- resources/views/campaigns/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Campaign Donasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'progress': 'progress 1.5s ease-out forwards'
                    },
                    keyframes: {
                        progress: {
                            '0%': { width: '0%' },
                            '100%': { width: 'var(--progress-width)' }
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-lg sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
                DonasiKita
            </h1>
            <div class="flex items-center space-x-6">
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Dashboard</a>
                <a href="{{ route('campaigns.create') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Buat Campaign</a>
                <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-red-600 hover:text-red-700 font-medium transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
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

        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4">
                Pilih Campaign yang Ingin Kamu Dukung
            </h2>
            <p class="text-lg text-gray-600">Setiap donasi membawa perubahan nyata</p>
        </div>

        @if($campaigns->isEmpty())
            <div class="text-center py-20 bg-white rounded-2xl shadow-lg">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <p class="text-2xl text-gray-600 font-semibold mb-4">Belum Ada Campaign</p>
                <p class="text-gray-500 mb-6">Mulai kampanye pertama Anda sekarang!</p>
                <a href="{{ route('campaigns.create') }}" class="inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    Buat Campaign Baru
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($campaigns as $campaign)
                    @php
                        $current  = $campaign->current_amount ?? 0;
                        $target   = $campaign->target_amount;
                        $percent  = $target > 0 ? min(100, round(($current / $target) * 100, 2)) : 0;
                        $progress = $percent . '%';
                    @endphp

                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                        {{-- Gambar Campaign --}}
                        <div class="h-48 bg-gradient-to-br from-blue-400 to-indigo-600 relative overflow-hidden">
                            @if($campaign->image)
                                <img src="{{ asset('storage/' . $campaign->image) }}" 
                                     alt="{{ $campaign->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full text-white text-center px-6">
                                    <div>
                                        <svg class="w-20 h-20 mx-auto mb-3 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                        <p class="text-lg font-semibold">{{ $campaign->title }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            {{-- Category Badge --}}
                            @if($campaign->category)
                            <div class="absolute top-3 left-3">
                                <span class="bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-full text-sm font-bold text-indigo-600 shadow-lg">
                                    {{ $campaign->category->icon ?? '📋' }} {{ $campaign->category->name }}
                                </span>
                            </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800 mb-3 line-clamp-2 hover:text-blue-600 transition">
                                {{ $campaign->title }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-5 line-clamp-3 leading-relaxed">
                                {{ $campaign->description }}
                            </p>

                            {{-- Progress Info --}}
                            <div class="mb-5">
                                <div class="flex justify-between text-sm font-medium mb-2">
                                    <span class="text-gray-700">Terkumpul</span>
                                    <span class="text-blue-600 font-bold">{{ $percent }}%</span>
                                </div>

                                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden shadow-inner">
                                    <div 
                                        class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-1000 ease-out"
                                        style="width: {{ $progress }}"
                                    ></div>
                                </div>

                                <div class="flex justify-between mt-3 text-sm">
                                    <span class="font-bold text-gray-800">
                                        Rp {{ number_format($current, 0, ',', '.') }}
                                    </span>
                                    <span class="text-gray-500">
                                        dari Rp {{ number_format($target, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="space-y-3">
                                {{-- Button Donasi --}}
                                <a href="{{ route('payments.create', ['campaign_id' => $campaign->id]) }}"
                                   class="block w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-center py-3 rounded-xl font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                    💰 Donasi Sekarang
                                </a>

                                {{-- Button Group --}}
                                <div class="grid grid-cols-2 gap-3">
                                    {{-- Button Detail --}}
                                    <a href="{{ route('campaign.show', $campaign->id) }}"
                                       class="flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        Detail
                                    </a>

                                   
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Footer --}}
    <footer class="bg-white mt-20 py-8 border-t">
        <div class="max-w-7xl mx-auto text-center text-gray-500 text-sm">
            © {{ date('Y') }} DonasiKita. Dibuat dengan ❤️ untuk perubahan yang lebih baik.
        </div>
    </footer>

</body>
</html>