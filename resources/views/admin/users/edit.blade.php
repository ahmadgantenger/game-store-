@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold">Edit Pelanggan: {{ $user->name }}</h2>
</div>

<div class="bg-white rounded shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block font-semibold mb-2">Nama</label>
            <input type="text" name="name" id="name" class="w-full px-4 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block font-semibold mb-2">Email</label>
            <input type="email" name="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded @error('email') border-red-500 @enderror" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Pelanggan</button>
            <a href="{{ route('admin.users') }}" class="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
