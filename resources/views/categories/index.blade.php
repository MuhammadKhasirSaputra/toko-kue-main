@extends('layouts.app')
@section('page-title', 'Kategori')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary-900">Kategori Kue</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola kategori produk</p>
    </div>
    <a href="{{ route('categories.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl transition shadow-md flex items-center">
        <i class="fa-solid fa-plus mr-2"></i> Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-primary-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Nama Kategori</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Jumlah Produk</th>
                <th class="px-6 py-4 text-center text-xs font-semibold text-primary-700 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($categories as $category)
            <tr class="hover:bg-primary-50 transition">
                <td class="px-6 py-4 font-semibold text-primary-900">{{ $category->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $category->products_count }} produk</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center space-x-2">
                        <a href="{{ route('categories.edit', $category) }}" class="p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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