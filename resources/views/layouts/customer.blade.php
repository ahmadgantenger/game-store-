<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="font-bold text-xl text-blue-600">Game Store</div>
                <div class="flex gap-6 items-center">
                    <a href="{{ route('shop.index') }}" class="hover:text-blue-600">Belanja</a>
                    <a href="{{ route('customer.cart') }}" class="hover:text-blue-600">
                        Keranjang
                        @php
                            $cartCount = auth()->user()->cartItems()->count();
                        @endphp
                        @if ($cartCount > 0)
                            <span class="bg-red-500 text-white rounded-full px-2 py-1 text-sm">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('customer.orders') }}" class="hover:text-blue-600">Pesanan Saya</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-blue-600">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-600">Logout</button>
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
