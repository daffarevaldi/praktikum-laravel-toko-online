@extends('layouts.main')

@section('title', 'Daftar Produk')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Daftar Produk</h1>
        @auth
            <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Tambah Produk</a>
        @endauth
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="flex gap-2 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="border rounded px-3 py-2 w-1/2">
        <select name="category" class="border rounded px-3 py-2">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Cari</button>
    </form>

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">No</th>
                <th class="border p-2">Nama Produk</th>
                <th class="border p-2">Kategori</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $product)
                <tr>
                    <td class="border p-2 text-center">{{ $index + 1 }}</td>
                    <td class="border p-2">
                        <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:underline font-medium">
                            {{ $product->name }}
                        </a>
                    </td>
                    <td class="border p-2">{{ $product->category?->name ?? '-' }}</td>
                    <td class="border p-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="border p-2 text-center">{{ $product->stock }}</td>
                    <td class="border p-2 text-center space-x-2">
                        <a href="{{ route('products.show', $product) }}" class="text-gray-600 hover:underline">Detail</a>
                        @auth
                            <a href="{{ route('products.edit', $product) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        @endauth
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="border p-4 text-center text-gray-500">Belum ada produk tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection