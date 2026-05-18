@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold">Edit Game: {{ $game->name }}</h2>
</div>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block font-semibold mb-2">Nama Game</label>
            <input type="text" name="name" id="name" class="w-full px-4 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" value="{{ old('name', $game->name) }}" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded @error('description') border-red-500 @enderror" required>{{ old('description', $game->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="price" class="block font-semibold mb-2">Harga (Rp)</label>
                <input type="number" name="price" id="price" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded @error('price') border-red-500 @enderror" value="{{ old('price', $game->price) }}" required>
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="stock" class="block font-semibold mb-2">Stok</label>
                <input type="number" name="stock" id="stock" class="w-full px-4 py-2 border border-gray-300 rounded @error('stock') border-red-500 @enderror" value="{{ old('stock', $game->stock) }}" required>
                @error('stock')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="category_id" class="block font-semibold mb-2">Kategori</label>
            <select name="category_id" id="category_id" class="w-full px-4 py-2 border border-gray-300 rounded @error('category_id') border-red-500 @enderror" required>
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $game->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="image" class="block font-semibold mb-2">Gambar Game</label>
            @if ($game->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="h-32 w-32 object-cover rounded">
                </div>
            @endif
            <input type="file" name="image" id="image" class="w-full px-4 py-2 border border-gray-300 rounded @error('image') border-red-500 @enderror" accept="image/*">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Game</button>
            <a href="{{ route('admin.games.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
