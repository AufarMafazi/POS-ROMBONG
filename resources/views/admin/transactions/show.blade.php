<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Transaksi: #{{ $transaction->invoice_code }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <div class="border-b pb-4 mb-4">
                    <h3 class="text-2xl font-bold text-center mb-2">SOTO ROMBONG</h3>
                    <p class="text-center text-gray-500 text-sm">JL.Gunung Pangrango Blok D No.16</p>
                    <p class="text-center text-gray-500 text-sm">Telp: 0856-9552-0445</p>
                </div>

                <div class="flex justify-between text-sm mb-4">
                    <div>
                        <p>No: <strong>{{ $transaction->invoice_code }}</strong></p>
                        <p>Tgl: {{ $transaction->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p>Kasir: {{ $transaction->user->name }}</p>
                        <p>Pelangan: {{ $transaction->customer_name }}</p>
                    </div>
                </div>

                <table class="w-full text-sm mb-6 border-collapse">
                    <thead class="border-b border-gray-300">
                        <tr>
                            <th class="py-2 w-4/12 text-center bg-gray-100">Menu</th>      
                            <th class="py-2 w-2/12 text-center bg-gray-100">Qty</th>     
                            <th class="py-2 w-3/12 text-center bg-gray-100">Harga</th>    
                            <th class="py-2 w-3/12 text-center bg-gray-100">Subtotal</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->details as $detail)
                        <tr class="border-b border-dashed border-gray-200">
                            <td class="py-3 text-center">{{ $detail->menu->name }}</td> 
                            <td class="py-3 text-center">{{ $detail->quantity }}</td>
                            <td class="py-3 text-center">Rp {{ number_format($detail->unit_price) }}</td>
                            <td class="py-3 text-center font-bold">Rp {{ number_format($detail->subtotal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex justify-end text-xl font-bold mb-8">
                    <span class="mr-4">TOTAL: </span>
                    <span>Rp {{ number_format($transaction->total_price) }}</span>
                </div>

                <div class="text-center">
                    <a href="{{ route('admin.transactions.index') }}" class="text-gray-500 hover:text-gray-700 underline">
                        &laquo; Kembali ke Riwayat
                    </a>
                    
                    <button onclick="window.print()" class="ml-4 bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">
                        Cetak Struk
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>