<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Game Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <nav class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="font-bold text-xl">Game Store Admin</div>
                <div class="flex gap-4 items-center">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-300">Dashboard</a>
                    <a href="{{ route('admin.games.index') }}" class="hover:text-gray-300">Games</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:text-gray-300">Kategori</a>
                    <a href="{{ route('admin.users') }}" class="hover:text-gray-300">Pelanggan</a>
                    <a href="{{ route('admin.orders') }}" class="hover:text-gray-300">Pesanan</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-gray-300">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if ($message = Session::get('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                {{ $message }}
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                {{ $message }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
