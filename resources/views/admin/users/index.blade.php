@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold">Kelola Pelanggan</h2>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Email</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Terdaftar Sejak</th>
                <th class="px-6 py-3 text-left font-semibold text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
            <tr class="border-t border-gray-200 hover:bg-gray-50">
                <td class="px-6 py-3">{{ $user->name }}</td>
                <td class="px-6 py-3">{{ $user->email }}</td>
                <td class="px-6 py-3">{{ $user->created_at->format('d M Y H:i') }}</td>
                <td class="px-6 py-3 space-x-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-3 text-center text-gray-500">Tidak ada pelanggan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $users->links() }}
</div>
@endsection
