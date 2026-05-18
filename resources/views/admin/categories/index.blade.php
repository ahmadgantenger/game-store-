@extends('layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-3xl font-bold">Kelola Kategori</h2>
    <a href="{{ route('admin.categories.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700">
        Tambah Kategori
    </a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama Kategori</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Deskripsi</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Jumlah Game</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
            <tr class="border-t border-gray-200 hover:bg-gray-50">
                <td class="px-6 py-3">{{ $category->name }}</td>
                <td class="px-6 py-3">{{ Str::limit($category->description, 50) }}</td>
                <td class="px-6 py-3">{{ $category->games()->count() }} game</td>
                <td class="px-6 py-3 space-x-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Yakin hapus? Semua game di kategori ini akan dihapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-3 text-center text-gray-500">Tidak ada kategori</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $categories->links() }}
</div>
@endsection
