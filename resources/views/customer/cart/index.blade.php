@extends('layouts.customer')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold">Keranjang Belanja</h2>
</div>

@if ($cartItems->count() > 0)
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Game</th>
                        <th class="px-6 py-3 text-left font-semibold">Harga</th>
                        <th class="px-6 py-3 text-left font-semibold">Jumlah</th>
                        <th class="px-6 py-3 text-left font-semibold">Subtotal</th>
                        <th class="px-6 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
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
                        <td class="px-6 py-3">Rp {{ number_format($item->game->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            <form action="{{ route('customer.cart.update', $item) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" min="1" max="{{ $item->game->stock }}" value="{{ $item->quantity }}" class="w-16 px-2 py-1 border border-gray-300 rounded text-sm">
                                <button type="submit" class="text-blue-600 hover:underline text-sm">Update</button>
                            </form>
                        </td>
                        <td class="px-6 py-3">Rp {{ number_format($item->game->price * $item->quantity, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            <form action="{{ route('customer.cart.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded shadow p-6 sticky top-4">
            <h3 class="font-bold text-lg mb-4">Ringkasan Pesanan</h3>
            <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pengiriman</span>
                    <span class="font-semibold">Gratis</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pajak</span>
                    <span class="font-semibold">Rp 0</span>
                </div>
            </div>
            <div class="flex justify-between text-lg font-bold mb-6">
                <span>Total</span>
                <span class="text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <form action="{{ route('customer.checkout') }}" method="POST" class="space-y-2">
                @csrf
                <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white rounded font-semibold hover:bg-green-700">
                    Checkout
                </button>
                <a href="{{ route('shop.index') }}" class="block w-full px-4 py-3 bg-gray-600 text-white rounded font-semibold hover:bg-gray-700 text-center">
                    Lanjut Belanja
                </a>
            </form>
        </div>
    </div>
</div>
@else
<div class="bg-white rounded shadow p-12 text-center">
    <p class="text-gray-500 mb-4">Keranjang belanja Anda kosong</p>
    <a href="{{ route('shop.index') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Mulai Belanja
    </a>
</div>
@endif
@endsection
