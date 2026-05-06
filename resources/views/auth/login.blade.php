@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<div class="w-full max-w-md">
    <div class="auth-card rounded-3xl shadow-2xl overflow-hidden border border-white/50">
        <div class="p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl mb-4 text-white text-2xl shadow-lg">
                    <i class="fa-solid fa-cake-candles"></i>
                </div>
                <h1 class="text-2xl font-bold text-primary-900">Selamat Datang</h1>
                <p class="text-gray-500 text-sm mt-2">Masuk ke panel admin Sweet Cake</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition bg-white"
                            placeholder="admin@sweetcake.com">
                    </div>
                    @error('email') <p class="text-danger-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition bg-white"
                            placeholder="••••••••">
                    </div>
                    @error('password') <p class="text-danger-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary-500 focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white font-semibold rounded-xl shadow-lg transition transform hover:scale-[1.02]">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500 border-t border-gray-200 pt-6">
                Belum punya akun? <a href="{{ route('register') }}" class="text-primary-600 font-semibold hover:underline">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection