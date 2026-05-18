@extends('layouts.customer')

@section('content')
<a href="{{ route('shop.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Kembali ke Toko</a>

<div class="bg-white rounded shadow p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            @if ($game->image)
                <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="w-full h-80 object-cover rounded">
            @else
                <div class="w-full h-80 bg-gray-200 flex items-center justify-center rounded">
                    <span class="text-gray-500">No Image</span>
                </div>
            @endif
        </div>

        <div class="md:col-span-2">
            <h2 class="text-3xl font-bold mb-2">{{ $game->name }}</h2>
            <p class="text-gray-600 mb-4">Kategori: <span class="font-semibold">{{ $game->category->name }}</span></p>
            
            <p class="text-gray-700 mb-6">{{ $game->description }}</p>

            <div class="flex items-center gap-4 mb-6">
                <span class="text-4xl font-bold text-blue-600">Rp {{ number_format($game->price, 0, ',', '.') }}</span>
                @if ($game->stock > 0)
                    <span class="px-4 py-2 bg-green-100 text-green-700 rounded font-semibold">Tersedia: {{ $game->stock }} unit</span>
                @else
                    <span class="px-4 py-2 bg-red-100 text-red-700 rounded font-semibold">Habis Stok</span>
                @endif
            </div>

            @if ($game->stock > 0)
            <form action="{{ route('customer.cart.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="game_id" value="{{ $game->id }}">
                
                <div>
                    <label for="quantity" class="block font-semibold mb-2">Jumlah</label>
                    <input type="number" name="quantity" id="quantity" min="1" max="{{ $game->stock }}" value="1" class="w-24 px-4 py-2 border border-gray-300 rounded">
                </div>

                <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded font-semibold hover:bg-green-700">
                    Tambah ke Keranjang
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

@if ($relatedGames->count() > 0)
<div class="mt-8">
    <h3 class="text-2xl font-bold mb-4">Game Sejenis</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($relatedGames as $relatedGame)
        <div class="bg-white rounded shadow hover:shadow-lg transition overflow-hidden">
            @if ($relatedGame->image)
                <img src="{{ asset('storage/' . $relatedGame->image) }}" alt="{{ $relatedGame->name }}" class="w-full h-40 object-cover">
            @else
                <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-500">No Image</span>
                </div>
            @endif
            <div class="p-4">
                <h4 class="font-bold text-sm mb-1">{{ $relatedGame->name }}</h4>
                <p class="text-sm text-gray-600 mb-3">Rp {{ number_format($relatedGame->price, 0, ',', '.') }}</p>
                <a href="{{ route('shop.show', $relatedGame) }}" class="block w-full px-4 py-2 text-center bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
