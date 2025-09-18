@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">
    <div class="max-w-3xl mx-auto bg-white dark:bg-[#112240] p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-yellow-500/20 transition">
        
        <!-- Header -->
        <h2 class="text-2xl font-bold mb-6 text-blue-600 dark:text-yellow-400 text-center">➕ Tambah Galeri</h2>

        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Judul -->
            <div class="mb-4">
                <label class="block mb-1 font-semibold text-gray-700 dark:text-yellow-400">Judul</label>
                <input type="text" name="title" 
                       class="w-full p-2 rounded-lg border border-gray-300 dark:border-yellow-500/20 bg-gray-50 dark:bg-[#0a192f] text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400 focus:outline-none" 
                       required>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label class="block mb-1 font-semibold text-gray-700 dark:text-yellow-400">Deskripsi</label>
                <textarea name="description" rows="4" 
                          class="w-full p-2 rounded-lg border border-gray-300 dark:border-yellow-500/20 bg-gray-50 dark:bg-[#0a192f] text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400 focus:outline-none" 
                          placeholder="Tambahkan deskripsi..." required></textarea>
            </div>

            <!-- Gambar -->
            <div class="mb-4">
                <label class="block mb-1 font-semibold text-gray-700 dark:text-yellow-400">Gambar</label>
                <input type="file" name="image" 
                       class="w-full text-gray-700 dark:text-white file:mr-4 file:py-2 file:px-4 
                              file:rounded-lg file:border-0 file:text-sm file:font-semibold 
                              file:bg-blue-500 file:text-white 
                              hover:file:bg-blue-600 
                              dark:file:bg-yellow-500 dark:file:text-black dark:hover:file:bg-yellow-400" 
                       required>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between">
                <a href="{{ route('galleries.index') }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">⬅️ Kembali</a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
