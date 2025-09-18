{{-- resources/views/admin/registrasi.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Registrasi Admin Baru')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500 p-6">
    <div class="max-w-lg w-full bg-white border border-gray-200 rounded-2xl p-6 shadow-xl
                dark:bg-[#112240] dark:border-yellow-500/30 transition">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">
            Registrasi Admin Baru
        </h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4
                        dark:bg-green-700 dark:text-white">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-blue-600 dark:text-yellow-400">
                    Nama
                </label>
                <input type="text" name="name" 
                       class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                              text-gray-700 dark:text-gray-200 p-2 rounded mt-1 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       required value="{{ old('name') }}">
                @error('name') <small class="text-red-500">{{ $message }}</small> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-blue-600 dark:text-yellow-400">
                    Email
                </label>
                <input type="email" name="email" 
                       class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                              text-gray-700 dark:text-gray-200 p-2 rounded mt-1 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       required value="{{ old('email') }}">
                @error('email') <small class="text-red-500">{{ $message }}</small> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-blue-600 dark:text-yellow-400">
                    Password
                </label>
                <input type="password" name="password" 
                       class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                              text-gray-700 dark:text-gray-200 p-2 rounded mt-1 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       required>
                @error('password') <small class="text-red-500">{{ $message }}</small> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-blue-600 dark:text-yellow-400">
                    Konfirmasi Password
                </label>
                <input type="password" name="password_confirmation" 
                       class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                              text-gray-700 dark:text-gray-200 p-2 rounded mt-1 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       required>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-500 text-white py-2 rounded-lg font-semibold 
                           hover:bg-blue-600 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 
                           transition duration-200">
                Daftarkan Admin
            </button>
        </form>
    </div>
</div>
@endsection
