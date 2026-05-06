@extends('layouts.app')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-card border border-gray-100 p-8">
    <h2 class="text-2xl font-bold text-primary-900 mb-6">Edit Kategori</h2>
    
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition" required>
            @error('name') <p class="text-danger-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('categories.index') }}" class="px-6 py-3 border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl transition shadow-md">Update</button>
        </div>
    </form>
</div>
@endsection