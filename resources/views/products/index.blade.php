@extends('layouts.app')
@section('page-title', 'Produk Kue')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary-900">Daftar Produk</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola produk kue Anda</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('export.products.pdf') }}" class="px-5 py-2.5 bg-danger-600 hover:bg-danger-500 text-white rounded-xl transition shadow-md flex items-center">
            <i class="fa-solid fa-file-pdf mr-2"></i> PDF
        </a>
        <a href="{{ route('export.products') }}" class="px-5 py-2.5 bg-success-600 hover:bg-success-500 text-white rounded-xl transition shadow-md flex items-center">
            <i class="fa-solid fa-file-excel mr-2"></i> Excel
        </a>
        <a href="{{ route('products.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl transition shadow-md flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> Tambah
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-primary-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Nama Produk</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Kategori</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Harga</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Stok</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-primary-700 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($products as $product)
            <tr class="hover:bg-primary-50 transition">
                <td class="px-6 py-4">
                    <div class="font-semibold text-primary-900">{{ $product->name }}</div>
                    <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                </td>
                <td class="px-6 py-4">
                    @if($product->category)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold" style="background-color: {{ $product->category->color }}20; color: {{ $product->category->color }}">
                            {{ $product->category->name }}
                        </span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-6 py-4 font-semibold text-primary-700">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    @if($product->stock <= 5)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-danger-50 text-danger-700">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $product->stock }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-success-50 text-success-700">
                            <i class="fa-solid fa-check mr-1"></i> {{ $product->stock }}
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center space-x-2">
                        <a href="{{ route('products.edit', $product) }}" class="p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-danger-50 hover:bg-danger-100 text-danger-600 rounded-lg transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection