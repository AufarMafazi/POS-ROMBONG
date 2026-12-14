<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium">Pendapatan Hari Ini</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($pendapatanHariIni) }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium">Transaksi Hari Ini</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ $transaksiHariIni }} <span class="text-sm font-normal">Struk</span></div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-medium">Total Menu</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalMenu }} <span class="text-sm font-normal">Item</span></div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm font-medium">Total Kategori</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalKategori }} <span class="text-sm font-normal">Jenis</span></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Transaksi Terakhir</h3>
                        <a href="{{ route('admin.transactions.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3">Invoice</th>
                                    <th class="px-4 py-3">Pelanggan</th>
                                    <th class="px-4 py-3">Total</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksiTerbaru as $trx)
                                <tr class="border-b">
                                    <td class="px-4 py-3 font-mono">{{ $trx->invoice_code }}</td>
                                    <td class="px-4 py-3">{{ $trx->customer_name }}</td>
                                    <td class="px-4 py-3 font-bold">Rp {{ number_format($trx->total_price) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Lunas</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-center">Belum ada transaksi hari ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                    <div class="flex flex-col gap-3">
                        <a href="{{ route('menus.create') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <span class="font-medium text-gray-700">+ Tambah Menu Baru</span>
                            <span class="text-gray-400">&rarr;</span>
                        </a>
                        <a href="{{ route('categories.create') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <span class="font-medium text-gray-700">+ Tambah Kategori</span>
                            <span class="text-gray-400">&rarr;</span>
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <span class="font-medium text-gray-700">Cek Laporan Lengkap</span>
                            <span class="text-gray-400">&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>