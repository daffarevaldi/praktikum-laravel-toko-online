@extends('layouts.main')

@section('title', $product->name)

@section('content')
    <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
    <p class="text-sm text-gray-500 mb-4">Kategori: {{ $product->category?->name ?? '-' }}</p>
    <p class="mb-4">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
    <p class="mb-1"><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p class="mb-6"><strong>Stok:</strong> {{ $product->stock }} unit</p>

    <a href="{{ route('products.index') }}" class="bg-gray-200 px-4 py-2 rounded">&larr; Kembali ke Daftar Produk</a>
@endsection