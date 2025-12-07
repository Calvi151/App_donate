<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Platform Donasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100">
    
    <div class="min-h-screen flex">
        
        <!-- Left Section Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 p-12 flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-white opacity-5 rounded-full -ml-48 -mb-48"></div>
            
            <div class="relative z-10">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/>
                        </svg>
                    </div>
                    <span class="text-white text-2xl font-bold">DonasiKu</span>
                </div>
                
                <h1 class="text-5xl font-bold text-white mb-6 leading-tight">
                    Berbagi Kebaikan,<br>Wujudkan Harapan
                </h1>
                <p class="text-blue-100 text-lg leading-relaxed">
                    Platform donasi terpercaya untuk menyalurkan bantuan Anda kepada mereka yang membutuhkan.
                </p>
            </div>
            
            <div class="relative z-10 grid grid-cols-3 gap-6 text-white">
                <div>
                    <div class="text-3xl font-bold">10K+</div>
                    <div class="text-blue-200 text-sm">Donatur Aktif</div>
                </div>
                <div>
                    <div class="text-3xl font-bold">500+</div>
                    <div class="text-blue-200 text-sm">Campaign Sukses</div>
                </div>
                <div>
                    <div class="text-3xl font-bold">5M+</div>
                    <div class="text-blue-200 text-sm">Dana Terkumpul</div>
                </div>
            </div>
        </div>

        <!-- Right Section - Login Form -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                
                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center justify-center mb-8">
                    <div class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang</h2>
                        <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:ring-blue-500 focus:bg-white focus:outline-none">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    
                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <input id="password" type="password" name="password" required
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-300 rounded-xl focus:ring-blue-500 focus:bg-white focus:outline-none">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        <!-- Remember -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Ingat saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition duration-200 shadow-lg hover:shadow-xl">
                            Masuk ke Dashboard
                        </button>

                        <!-- Divider -->
                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500">Atau</span>
                            </div>
                        </div>

                        <!-- Register -->
                        <div class="text-center">
                            <span class="text-gray-600">Belum punya akun? </span>
                            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">
                                Daftar Sekarang
                            </a>
                        </div>
                    </form>
                </div>

                <p class="text-center text-sm text-gray-500 mt-8">
                    © 2024 DonasiKu. Platform donasi terpercaya Indonesia.
                </p>
            </div>
        </div>
    </div>


</body>
</html>