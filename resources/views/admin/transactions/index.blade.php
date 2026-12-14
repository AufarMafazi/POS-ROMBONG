<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-lg font-bold mb-4">Laporan Penjualan Soto Rombong</h3>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kode Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kasir</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($transactions as $trx)
                        <tr>
                            <td class="px-6 py-4 text-sm">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 text-sm font-mono">{{ $trx->invoice_code }}</td>
                            <td class="px-6 py-4 text-sm">{{ $trx->customer_name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $trx->user->name }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">Rp {{ number_format($trx->total_price) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.transactions.show', $trx->id) }}" class="text-blue-600 hover:text-blue-900 font-bold">Lihat Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>