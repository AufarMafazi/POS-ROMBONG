<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kasir Soto Rombong') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Daftar Menu</h3>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($menus as $menu)
                        <div class="border rounded-lg p-4 flex flex-col items-center text-center hover:shadow-md transition">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" class="h-24 w-full object-cover rounded mb-2">
                            @else
                                <div class="h-24 w-full bg-gray-200 rounded mb-2 flex items-center justify-center text-gray-500">No Image</div>
                            @endif
                            
                            <h4 class="font-bold text-sm">{{ $menu->name }}</h4>
                            <p class="text-gray-600 text-xs mb-2">Stok: {{ $menu->stock }}</p>
                            <p class="text-blue-600 font-bold mb-2">Rp {{ number_format($menu->price) }}</p>
                            
                            @if(isset($cart[$menu->id]))
    
                                <div class="flex items-center justify-center gap-3">
                                    
                                    <form action="{{ route('kasir.decreaseCart', $menu->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-700 font-bold transition">
                                            -
                                        </button>
                                    </form>

                                    <span class="font-bold text-lg text-gray-800">
                                        {{ $cart[$menu->id]['quantity'] }}
                                    </span>

                                    <form action="{{ route('kasir.addToCart', $menu->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-blue-700 font-bold transition">
                                            +
                                        </button>
                                    </form>
                                </div>

                            @else

                                <form action="{{ route('kasir.addToCart', $menu->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-blue-600 text-white text-sm font-bold py-2 px-4 rounded hover:bg-blue-700 transition shadow">
                                        + Tambah
                                    </button>
                                </form>

                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-1 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit relative" 
                    x-data="paymentHandler()">
                    
                    <h3 class="text-lg font-bold mb-4">Keranjang Pesanan</h3>
                    
                    @if(count($cart) > 0)
                        <form action="{{ route('kasir.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4 overflow-y-auto max-h-60">
                                @foreach($cart as $id => $details)
                                <div class="flex justify-between items-center border-b py-2 text-sm">
                                    <div>
                                        <span class="font-bold block">{{ $details['name'] }}</span>
                                        <div class="text-xs text-gray-500">
                                            {{ $details['quantity'] }} x Rp {{ number_format($details['price']) }}
                                        </div>
                                    </div>
                                    <span class="font-bold">Rp {{ number_format($details['price'] * $details['quantity']) }}</span>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="flex justify-between font-bold text-lg mb-4 pt-2 border-t border-black">
                                <span>Total:</span>
                                <span>Rp {{ number_format($total_price) }}</span>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                                <input type="text" name="customer_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required placeholder="Budi/Siti">
                            </div>

                            <button type="button" @click="startPayment()" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-bold transition shadow-lg">
                                BAYAR SEKARANG
                            </button>

                            <div x-show="showModal" 
                                style="display: none;"
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 backdrop-blur-sm transition-opacity">
                                
                                <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm text-center transform transition-all scale-100 mx-4">
                                    
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">Scan QRIS</h3>
                                    <p class="text-sm text-gray-500 mb-4">Silakan scan kode di bawah ini</p>

                                    <div class="bg-gray-100 p-4 rounded-lg mb-4 inline-block">
                                        <img src="{{ asset('img/qris.jpg') }}" alt="QRIS Code" class="w-48 h-48 object-contain mix-blend-multiply">
                                    </div>

                                    <div class="mb-6">
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Waktu Pembayaran</p>
                                        <div class="text-3xl font-mono font-bold text-red-600" x-text="formatTime(timeLeft)"></div>
                                    </div>

                                    <div class="flex flex-col gap-3">
                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                            Sudah Bayar & Proses
                                        </button>
                                        
                                        <button type="button" @click="closePayment()" class="text-gray-500 hover:text-gray-800 text-sm underline">
                                            Batalkan Pembayaran
                                        </button>
                                    </div>

                                </div>
                            </div>
                            </form>
                    @else
                        <div class="flex flex-col items-center justify-center h-48 text-gray-400">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <p>Keranjang kosong</p>
                        </div>
                    @endif
                </div>

                <script>
                    function paymentHandler() {
                        return {
                            showModal: false,
                            timeLeft: 300, // 5 menit = 300 detik
                            timerInterval: null,

                            // Fungsi Format Waktu (Contoh: 300 detik jadi 05:00)
                            formatTime(seconds) {
                                const minutes = Math.floor(seconds / 60);
                                const remainingSeconds = seconds % 60;
                                return `${String(minutes).padStart(2, '0')}:${String(remainingSeconds).padStart(2, '0')}`;
                            },

                            // Mulai Timer
                            startPayment() {
                                // Cek dulu apakah nama pelanggan diisi (Validasi sederhana)
                                const customerInput = document.querySelector('input[name="customer_name"]');
                                if(customerInput && customerInput.value.trim() === "") {
                                    alert("Harap isi Nama Pelanggan terlebih dahulu!");
                                    customerInput.focus();
                                    return;
                                }

                                this.showModal = true;
                                this.timeLeft = 300; // Reset ke 5 menit
                                
                                // Jalanin hitung mundur
                                this.timerInterval = setInterval(() => {
                                    if (this.timeLeft > 0) {
                                        this.timeLeft--;
                                    } else {
                                        // Kalau waktu habis
                                        this.closePayment();
                                        alert("Waktu pembayaran habis!");
                                    }
                                }, 1000);
                            },

                            // Tutup Modal & Matikan Timer
                            closePayment() {
                                this.showModal = false;
                                clearInterval(this.timerInterval);
                            }
                        }
                    }
                </script>

            </div>
        </div>
    </div>
</x-app-layout>