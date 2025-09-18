@extends('admin.layouts.app')

@section('title', 'Daftar Gambar Slider')

@section('content')
<div class="p-4 md:p-8 min-h-screen bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">
    <!-- Wrapper -->
    <div class="bg-white dark:bg-[#112240] rounded-[60px] p-6 md:p-10 shadow-xl border border-gray-200 dark:border-yellow-500/30 transition">
        
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">
            <h2 class="text-3xl font-bold text-blue-600 dark:text-yellow-400">📸 Daftar Gambar Slider</h2>
            <a href="{{ route('hero-images.create') }}" 
               class="px-5 py-2 bg-blue-500 text-white rounded-full shadow-md hover:bg-blue-600 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition transform hover:scale-105">
                + Tambah Gambar
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded-xl shadow dark:bg-green-700 dark:text-white transition">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($images as $img)
                <div class="overflow-hidden bg-gray-100 dark:bg-black/80 backdrop-blur-md rounded-2xl shadow-xl p-2 border border-gray-200 dark:border-yellow-500/20 transition">
                    <img src="{{ asset('storage/' . $img->path) }}" 
                         alt="Slider Image" 
                         class="object-cover w-full h-48 rounded-xl">
                    <div class="p-4">
                        @if($img->title)
                            <h2 class="text-lg font-semibold text-blue-600 dark:text-yellow-400">{{ $img->title }}</h2>
                        @endif
                        @if($img->subtitle)
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $img->subtitle }}</p>
                        @endif
                        <form action="{{ route('hero-images.destroy', $img->id) }}" method="POST" class="mt-3">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Yakin hapus gambar ini?')" 
                                    class="px-3 py-1 text-white bg-red-500 rounded hover:bg-red-600 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-center text-blue-600 dark:text-yellow-400">
                    Belum ada gambar slider.
                </p>
            @endforelse
        </div>
    </div>
</div>
@endsection
