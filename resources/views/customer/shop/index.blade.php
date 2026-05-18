@extends('layouts.customer')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold">Toko Game Kami</h2>
    <p class="text-gray-600 mt-2">Temukan game favorit Anda dengan harga terbaik</p>
</div>

<!-- Game Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse ($games as $game)
    <div class="bg-white rounded shadow hover:shadow-lg transition overflow-hidden">
        @if ($game->image)
            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="w-full h-40 object-cover">
        @else
            <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-500">No Image</span>
            </div>
        @endif
        <div class="p-4">
            <h3 class="font-bold text-lg mb-1">{{ $game->name }}</h3>
            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($game->description, 60) }}</p>
            <div class="mb-3">
                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">{{ $game->category->name }}</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($game->price, 0, ',', '.') }}</span>
                <span class="text-sm text-gray-600">
                    @if ($game->stock > 0)
                        <span class="text-green-600">Tersedia</span>
                    @else
                        <span class="text-red-600">Habis</span>
                    @endif
                </span>
            </div>
            <div class="space-y-2">
                <a href="{{ route('shop.show', $game) }}" class="block w-full px-4 py-2 text-center bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                    Lihat Detail
                </a>
                @if ($game->stock > 0)
                    <form action="{{ route('customer.cart.store') }}" method="POST" class="block">
                        @csrf
                        <input type="hidden" name="game_id" value="{{ $game->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                            Ke Keranjang
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 text-center py-8">
        <p class="text-gray-500">Tidak ada game tersedia</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $games->links() }}
</div>
@endsection
