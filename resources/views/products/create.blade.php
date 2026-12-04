@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Tambah Produk Baru</h1>

    <form method="POST" action="{{ route('products.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block font-medium">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" class="border rounded w-full p-2">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Kategori</label>
            <select name="category_id" class="border rounded w-full p-2">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}" class="border rounded w-full p-2">
            @error('price') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', 0) }}" class="border rounded w-full p-2">
            @error('stock') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium">Deskripsi (Opsional)</label>
            <textarea name="description" rows="3" class="border rounded w-full p-2">{{ old('description') }}</textarea>
            @error('description') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Produk</button>
            <a href="{{ route('products.index') }}" class="bg-gray-300 px-4 py-2 rounded">Batal</a>
        </div>
    </form>
@endsection