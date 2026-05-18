@extends('layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-3xl font-bold">Kelola Game</h2>
    <a href="{{ route('admin.games.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700">
        Tambah Game
    </a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama Game</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Kategori</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Harga</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Stok</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Gambar</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($games as $game)
            <tr class="border-t border-gray-200 hover:bg-gray-50">
                <td class="px-6 py-3">{{ $game->name }}</td>
                <td class="px-6 py-3">{{ $game->category->name }}</td>
                <td class="px-6 py-3">Rp {{ number_format($game->price, 0, ',', '.') }}</td>
                <td class="px-6 py-3">
                    <span class="px-3 py-1 rounded text-sm bg-{{ $game->stock > 0 ? 'green' : 'red' }}-100 text-{{ $game->stock > 0 ? 'green' : 'red' }}-700">
                        {{ $game->stock }} unit
                    </span>
                </td>
                <td class="px-6 py-3">
                    @if ($game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="h-10 w-10 object-cover rounded">
                    @else
                        <span class="text-gray-500">Tidak ada</span>
                    @endif
                </td>
                <td class="px-6 py-3 space-x-2">
                    <a href="{{ route('admin.games.edit', $game) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.games.destroy', $game) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-3 text-center text-gray-500">Tidak ada game</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $games->links() }}
</div>
@endsection
