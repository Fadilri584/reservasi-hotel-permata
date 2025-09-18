@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">
    <div class="max-w-3xl mx-auto bg-white dark:bg-[#112240] p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-yellow-500/20 transition">
        
        <!-- Header -->
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">✏️ Edit Galeri</h2>

        <!-- Form Edit -->
        <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700 dark:text-yellow-400">Judul</label>
                <input type="text" name="title" value="{{ $gallery->title }}" 
                       class="w-full p-3 rounded-lg border border-gray-300 dark:border-yellow-500/20 
                              bg-gray-50 dark:bg-[#0a192f] text-gray-900 dark:text-white 
                              focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400 focus:outline-none" 
                       required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700 dark:text-yellow-400">Deskripsi</label>
                <textarea name="description" rows="4" 
                          class="w-full p-3 rounded-lg border border-gray-300 dark:border-yellow-500/20 
                                 bg-gray-50 dark:bg-[#0a192f] text-gray-900 dark:text-white 
                                 focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400 focus:outline-none" 
                          required>{{ $gallery->description }}</textarea>
            </div>

            <!-- Gambar -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700 dark:text-yellow-400">Gambar</label>
                <input type="file" name="image" 
                       class="w-full text-gray-700 dark:text-white 
                              file:mr-4 file:py-2 file:px-4 
                              file:rounded-lg file:border-0 file:text-sm file:font-semibold 
                              file:bg-blue-500 file:text-white hover:file:bg-blue-600 
                              dark:file:bg-yellow-500 dark:file:text-black dark:hover:file:bg-yellow-400">

                @if($gallery->image && file_exists(public_path('uploads/gallery/'.$gallery->image)))
                    <p class="text-sm text-gray-500 dark:text-gray-300 mt-2">Gambar saat ini:</p>
                    <img src="{{ asset('uploads/gallery/'.$gallery->image) }}" 
                         alt="{{ $gallery->title }}" 
                         class="w-32 h-20 object-cover rounded-lg mt-2 border border-gray-300 dark:border-yellow-400">
                @endif
            </div>

            <!-- Tombol -->
            <div class="flex justify-between">
                <a href="{{ route('galleries.index') }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">⬅️ Kembali</a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 
                               dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition">💾 Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
