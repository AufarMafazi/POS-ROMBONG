<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Soto Rombong</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 leading-normal tracking-normal">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden p-4">
        
        <div class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-orange-200 rounded-full mix-blend-multiply filter blur-[64px] opacity-60 animate-blob z-0"></div>
        <div class="absolute top-0 right-0 translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-yellow-200 rounded-full mix-blend-multiply filter blur-[64px] opacity-60 animate-blob animation-delay-2000 z-0"></div>
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-80 h-80 bg-red-200 rounded-full mix-blend-multiply filter blur-[64px] opacity-60 animate-blob animation-delay-4000 z-0"></div>
        <div class="relative z-10 w-full sm:max-w-md">
            
            <div class="text-center mb-6">
                <div class="bg-white/80 backdrop-blur-sm p-3 rounded-full shadow-sm inline-block mb-4">
                    <img src="{{ asset('img/logo-soto.png') }}" alt="Logo" class="w-16 h-16 object-cover rounded-full">
                </div>
                <h2 class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight">
                    Soto Rombong
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Dibuat Oleh Al, Aufar, Ikwandi, Rafli, Firman
                </p>
            </div>

            <div class="px-8 py-10 bg-white/80 shadow-2xl backdrop-blur-sm overflow-hidden sm:rounded-2xl ring-1 ring-gray-900/5">
                
                @if ($errors->any())
                    <div class="mb-6 bg-red-50/90 border-l-4 border-red-500 text-red-700 p-4 text-sm rounded-r" role="alert">
                        <p class="font-bold">Gagal Masuk</p>
                        <p>Email atau password salah.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="email" class="block mb-2 text-sm font-bold text-gray-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                            class="w-full px-4 py-3 rounded-lg bg-white/70 border border-gray-300 text-gray-900 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-150 ease-in-out shadow-sm"
                            placeholder="nama@email.com">
                    </div>

                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-sm text-orange-600 hover:text-orange-800 font-semibold hover:underline" href="{{ route('password.request') }}">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required 
                            class="w-full px-4 py-3 rounded-lg bg-white/70 border border-gray-300 text-gray-900 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition duration-150 ease-in-out shadow-sm"
                            placeholder="••••••••">
                    </div>

                    <div class="flex items-center mb-6">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500 w-4 h-4" name="remember">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya di perangkat ini</span>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-gradient-to-r from-gray-900 to-gray-800 hover:from-orange-600 hover:to-orange-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all duration-200 transform hover:scale-[1.02]">
                        MASUK SEKARANG
                    </button>

                </form>
            </div>
            
        </div>

        <div class="mt-8 text-center text-xs text-gray-500 relative z-10">
            &copy; {{ date('Y') }} Soto Rombong Project.
        </div>

    </div>
</body>
</html>