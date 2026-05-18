@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Pesanan</a>
    <h2 class="text-3xl font-bold mt-2">Detail Pesanan #{{ $order->id }}</h2>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded shadow p-6">
        <h3 class="font-bold text-lg mb-4">Informasi Pesanan</h3>
        <div class="space-y-2 text-sm">
            <div>
                <span class="text-gray-600">ID Pesanan:</span>
                <strong>#{{ $order->id }}</strong>
            </div>
            <div>
                <span class="text-gray-600">Status:</span>
                <strong class="px-3 py-1 rounded text-sm bg-{{ $order->status == 'completed' ? 'green' : ($order->status == 'pending' ? 'yellow' : 'red') }}-100 text-{{ $order->status == 'completed' ? 'green' : ($order->status == 'pending' ? 'yellow' : 'red') }}-700">
                    {{ ucfirst($order->status) }}
                </strong>
            </div>
            <div>
                <span class="text-gray-600">Tanggal Pesanan:</span>
                <strong>{{ $order->created_at->format('d M Y H:i') }}</strong>
            </div>
            <div>
                <span class="text-gray-600">Total Harga:</span>
                <strong class="text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h3 class="font-bold text-lg mb-4">Informasi Pelanggan</h3>
        <div class="space-y-2 text-sm">
            <div>
                <span class="text-gray-600">Nama:</span>
                <strong>{{ $order->user->name }}</strong>
            </div>
            <div>
                <span class="text-gray-600">Email:</span>
                <strong>{{ $order->user->email }}</strong>
            </div>
            <div>
                <span class="text-gray-600">Terdaftar Sejak:</span>
                <strong>{{ $order->user->created_at->format('d M Y') }}</strong>
            </div>
        </div>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h3 class="font-bold text-lg mb-4">Ringkasan</h3>
        <div class="space-y-2 text-sm">
            <div>
                <span class="text-gray-600">Jumlah Item:</span>
                <strong>{{ $order->orderItems->count() }} item</strong>
            </div>
            <div>
                <span class="text-gray-600">Total Harga:</span>
                <strong class="text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded shadow p-6 mt-6">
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
                <td class="px-6 py-3">{{ $item->game->name }}</td>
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
@endsection
