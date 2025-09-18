@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-8 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500 flex items-center justify-center">
    <div class="max-w-lg w-full bg-white dark:bg-[#112240] p-6 rounded-3xl shadow-xl border border-gray-200 dark:border-yellow-500/30 text-gray-800 dark:text-white transition">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">➕ Tambah Admin Baru</h2>

        @if(session('error'))
            <div class="bg-red-100 dark:bg-red-700 text-red-800 dark:text-white px-4 py-2 rounded mb-4 transition">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admins.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-semibold mb-1 text-blue-600 dark:text-yellow-400">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="w-full border border-gray-300 dark:border-yellow-500/30 px-3 py-2 rounded-lg bg-gray-50 dark:bg-[#112240] text-gray-800 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                @error('name') <small class="text-red-600 dark:text-red-400">{{ $message }}</small> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-1 text-blue-600 dark:text-yellow-400">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="w-full border border-gray-300 dark:border-yellow-500/30 px-3 py-2 rounded-lg bg-gray-50 dark:bg-[#112240] text-gray-800 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                @error('email') <small class="text-red-600 dark:text-red-400">{{ $message }}</small> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-1 text-blue-600 dark:text-yellow-400">Password</label>
                <input type="password" name="password" 
                       class="w-full border border-gray-300 dark:border-yellow-500/30 px-3 py-2 rounded-lg bg-gray-50 dark:bg-[#112240] text-gray-800 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                @error('password') <small class="text-red-600 dark:text-red-400">{{ $message }}</small> @enderror
            </div>

            <div>
                <label class="block font-semibold mb-1 text-blue-600 dark:text-yellow-400">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" 
                       class="w-full border border-gray-300 dark:border-yellow-500/30 px-3 py-2 rounded-lg bg-gray-50 dark:bg-[#112240] text-gray-800 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
            </div>

            <div class="text-center mt-4">
                <button type="submit" 
                        class="bg-blue-500 dark:bg-yellow-500 text-white dark:text-black px-6 py-2 rounded-full shadow-lg hover:scale-105 hover:shadow-blue-300 dark:hover:shadow-yellow-300 transform transition">
                    💾 Simpan Admin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
