@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold">Dashboard Admin</h2>
    <p class="text-gray-500 mt-2">Selamat datang di Game Store Administration Panel</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <!-- Total Customers Card -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-semibold">Total Pelanggan</p>
                <p class="text-4xl font-bold mt-2">{{ $totalUsers }}</p>
            </div>
            <div class="bg-blue-400 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a9 9 0 0118 0v2h-2v-2a7 7 0 00-14 0v2H6v-2z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Games Card -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-semibold">Total Game</p>
                <p class="text-4xl font-bold mt-2">{{ $totalGames }}</p>
            </div>
            <div class="bg-purple-400 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Categories Card -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-semibold">Total Kategori</p>
                <p class="text-4xl font-bold mt-2">{{ $totalCategories }}</p>
            </div>
            <div class="bg-green-400 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Orders Card -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm font-semibold">Total Pesanan</p>
                <p class="text-4xl font-bold mt-2">{{ $totalOrders }}</p>
            </div>
            <div class="bg-orange-400 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Revenue Card -->
    <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-pink-100 text-sm font-semibold">Total Pendapatan</p>
                <p class="text-2xl font-bold mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-pink-400 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Links -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <a href="{{ route('admin.games.index') }}" class="p-4 bg-white rounded shadow hover:shadow-lg transition border-l-4 border-purple-500">
        <h3 class="font-bold text-lg text-purple-600">Kelola Game</h3>
        <p class="text-gray-600">Tambah, edit, atau hapus game</p>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="p-4 bg-white rounded shadow hover:shadow-lg transition border-l-4 border-green-500">
        <h3 class="font-bold text-lg text-green-600">Kelola Kategori</h3>
        <p class="text-gray-600">Kelola kategori game</p>
    </a>
    <a href="{{ route('admin.users') }}" class="p-4 bg-white rounded shadow hover:shadow-lg transition border-l-4 border-blue-500">
        <h3 class="font-bold text-lg text-blue-600">Kelola Pelanggan</h3>
        <p class="text-gray-600">Lihat dan kelola data pelanggan</p>
    </a>
    <a href="{{ route('admin.orders') }}" class="p-4 bg-white rounded shadow hover:shadow-lg transition border-l-4 border-orange-500">
        <h3 class="font-bold text-lg text-orange-600">Lihat Pesanan</h3>
        <p class="text-gray-600">Lihat semua pesanan pelanggan</p>
    </a>
</div>
@endsection
