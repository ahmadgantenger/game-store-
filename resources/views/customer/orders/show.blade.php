@extends('layouts.customer')

@section('content')
<a href="{{ route('customer.orders') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Kembali ke Riwayat Pesanan</a>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded shadow p-6">
        <h3 class="font-bold text-lg mb-4">Informasi Pesanan</h3>
        <div class="space-y-2 text-sm">
            <div>
                <span class="text-gray-600">ID Pesanan:</span>
                <strong>#{{ $order->id }}</strong>
            </div>
            <div>
                <span class="text-gray-600">Status:</span>
                <strong class="px-3 py-1 rounded text-sm bg-{{ $order->status == 'completed' ? 'green' : ($order->status == 'pending' ? 'yellow' : 'red') }}-100 text-{{ $order->status == 'completed' ? 'green' : ($order->status == 'pending' ? 'yellow' : 'red') }}-700 inline-block">
                    {{ $order->status == 'completed' ? 'Selesai' : ($order->status == 'pending' ? 'Menunggu' : 'Dibatalkan') }}
                </strong>
            </div>
            <div>
                <span class="text-gray-600">Tanggal Pesanan:</span>
                <strong>{{ $order->created_at->format('d M Y H:i') }}</strong>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h3 class="font-bold text-lg mb-4">Alamat Pengiriman</h3>
        <div class="space-y-2 text-sm">
            <p class="font-semibold">{{ auth()->user()->name }}</p>
            <p class="text-gray-600">{{ auth()->user()->email }}</p>
            <p class="text-gray-600 text-xs mt-2">Anda akan menerima link download game di email Anda setelah pembayaran dikonfirmasi.</p>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h3 class="font-bold text-lg mb-4">Ringkasan Pesanan</h3>
        <div class="space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Jumlah Item:</span>
                <strong>{{ $order->orderItems->count() }} item</strong>
            </div>
            <div class="flex justify-between text-sm pb-2 border-b border-gray-200">
                <span class="text-gray-600">Total Harga:</span>
                <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
            </div>
            <div class="flex justify-between text-lg font-bold text-blue-600 pt-2">
                <span>Total Bayar:</span>
                <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded shadow p-6">
    <h3 class="font-bold text-lg mb-4">Item Pesanan</h3>
    <table class="w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Game</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Harga Satuan</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Jumlah</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItems as $item)
            <tr class="border-t border-gray-200">
                <td class="px-6 py-3">
                    <div class="flex gap-3">
                        @if ($item->game->image)
                            <img src="{{ asset('storage/' . $item->game->image) }}" alt="{{ $item->game->name }}" class="w-12 h-12 object-cover rounded">
                        @endif
                        <div>
                            <h4 class="font-semibold">{{ $item->game->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $item->game->category->name }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="px-6 py-3">{{ $item->quantity }}</td>
                <td class="px-6 py-3">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="border-t border-gray-200 font-bold bg-gray-50">
                <td colspan="3" class="px-6 py-3 text-right">Total:</td>
                <td class="px-6 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mt-6">
    <a href="{{ route('customer.orders') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 inline-block">
        Kembali ke Riwayat Pesanan
    </a>
</div>
@endsection
