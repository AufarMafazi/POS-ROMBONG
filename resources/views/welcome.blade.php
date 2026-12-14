<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soto Rombong - POS System</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-96 h-96 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 -translate-x-1/2 -translate-y-1/2 animate-blob"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 translate-x-1/2 -translate-y-1/2 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-20 w-96 h-96 bg-red-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>

        <div class="relative z-10 w-full max-w-2xl px-6 lg:px-8 text-center">
            
            <div class="mb-8 flex justify-center">
                <div class="p-4 bg-white rounded-full shadow-lg">
                    <img src="{{ asset('img/logo-soto.png') }}" alt="Logo Soto Rombong" class="w-24 h-24 object-contain">
                </div>
            </div>

            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-6xl mb-4">
                Soto Rombong
            </h1>
            <p class="text-lg leading-8 text-gray-600 mb-8">
                Sistem Kasir & Manajemen Stok Terintegrasi.<br>
                Kelola pesanan soto dengan cepat, mudah, dan akurat.<br>
                Dibuat Oleh Al, Aufar, Ikwandi, Rafli, Firman
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto rounded-md bg-gray-900 px-8 py-3 text-sm font-semibold text-white shadow-sm hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900 transition-all transform hover:scale-105">
                            Masuk ke Dashboard &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto rounded-md bg-orange-600 px-8 py-3 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-all transform hover:scale-105">
                            Log in Sekarang
                        </a>

                        @if (Route::has('register'))
                            @endif
                    @endauth
                @endif
            </div>

            <div class="mt-16 text-sm text-gray-400">
                &copy; {{ date('Y') }} Soto Rombong Project. Built with Laravel.
            </div>

        </div>
    </div>

</body>
</html>