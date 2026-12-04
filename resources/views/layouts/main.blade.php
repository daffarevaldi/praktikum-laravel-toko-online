<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Online')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow p-4 mb-6">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="{{ route('products.index') }}" class="font-bold text-lg text-blue-600">Toko Online</a>
            <div class="space-x-4 flex items-center">
                <a href="{{ route('products.index') }}" class="hover:underline">Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>