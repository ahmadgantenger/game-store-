@extends('layouts.customer')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold">Riwayat Pesanan Saya</h2>
</div>

@if ($orders->count() > 0)
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">ID Pesanan</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Jumlah Item</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Total Harga</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
            <tr class="border-t border-gray-200 hover:bg-gray-50">
                <td class="px-6 py-3 font-semibold">#{{ $order->id }}</td>
                <td class="px-6 py-3">{{ $order->orderItems->count() }} item</td>
                <td class="px-6 py-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="px-6 py-3">
                    <span class="px-3 py-1 rounded text-sm bg-{{ $order->status == 'completed' ? 'green' : ($order->status == 'pending' ? 'yellow' : 'red') }}-100 text-{{ $order->status == 'completed' ? 'green' : ($order->status == 'pending' ? 'yellow' : 'red') }}-700">
                        {{ $order->status == 'completed' ? 'Selesai' : ($order->status == 'pending' ? 'Menunggu' : 'Dibatalkan') }}
                    </span>
                </td>
                <td class="px-6 py-3">{{ $order->created_at->format('d M Y H:i') }}</td>
                <td class="px-6 py-3">
                    <a href="{{ route('customer.order.show', $order) }}" class="text-blue-600 hover:underline">Lihat Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $orders->links() }}
</div>
@else
<div class="bg-white rounded shadow p-12 text-center">
    <p class="text-gray-500 mb-4">Anda belum memiliki pesanan</p>
    <a href="{{ route('shop.index') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Mulai Belanja Sekarang
    </a>
</div>
@endif
@endsection
