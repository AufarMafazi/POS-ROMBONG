<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - Soto Rombong</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        
        <div class="mb-8 text-center">
            <div class="bg-white p-3 rounded-full shadow-sm inline-block mb-4">
                <img src="{{ asset('img/logo-soto.png') }}" alt="Logo" class="w-16 h-16 object-cover rounded-full">
            </div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Reset Password</h1>
            <p class="text-gray-500 mt-2 text-sm">Soto Rombong POS System</p>
        </div>

        <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-lg overflow-hidden sm:rounded-xl">
            
            <div class="mb-6 text-sm text-gray-600">
                {{ __('Lupa password? Tenang saja. Masukkan alamat email Anda di bawah ini, dan kami akan mengirimkan link untuk membuat password baru.') }}
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded border border-green-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 text-sm">
                    <p class="font-bold">Terjadi Kesalahan</p>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-6">
                    <label for="email" class="block mb-2 text-sm font-semibold text-gray-700">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                        class="w-full px-4 py-2.5 rounded-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-2 focus:ring-gray-800 focus:border-gray-800 transition duration-150 ease-in-out"
                        placeholder="nama@email.com">
                </div>

                <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 px-4 rounded-lg shadow transition duration-200 transform active:scale-95 mb-4">
                    KIRIM LINK RESET
                </button>
                
                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-gray-900 underline">
                        &laquo; Kembali ke Halaman Login
                    </a>
                </div>

            </form>
        </div>

        <div class="mt-8 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Soto Rombong. All rights reserved.
        </div>

    </div>
</body>
</html>