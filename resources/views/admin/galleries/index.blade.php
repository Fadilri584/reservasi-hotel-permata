@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">
    <div class="max-w-6xl mx-auto bg-white dark:bg-[#112240] p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-yellow-500/20 transition">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-3">
            <h2 class="text-2xl font-bold text-blue-600 dark:text-yellow-400">📸 Daftar Galeri</h2>
            <a href="{{ route('galleries.create') }}" 
               class="px-4 py-2 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition">
                ➕ Tambah Galeri
            </a>
        </div>

        <!-- Pesan sukses -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg dark:bg-green-700 dark:text-white transition">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Galeri -->
        <div class="overflow-x-auto rounded-lg shadow-inner">
            <table class="w-full text-gray-800 dark:text-white border border-gray-200 dark:border-yellow-500/20 table-auto transition">
                <thead class="bg-blue-100 dark:bg-yellow-500/20 text-blue-700 dark:text-yellow-400">
                    <tr>
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Judul</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-left">Gambar</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($galleries as $gallery)
                        <tr class="border-b border-gray-200 dark:border-yellow-500/20 hover:bg-blue-50 dark:hover:bg-yellow-500/10 transition">
                            <td class="p-3">{{ $loop->iteration }}</td>
                            <td class="p-3 font-semibold">{{ $gallery->title }}</td>
                            <td class="p-3">{{ Str::limit($gallery->description, 50, '...') }}</td>
                            <td class="p-3">
                                @php
                                    $imagePath = public_path('uploads/gallery/' . $gallery->image);
                                @endphp
                                @if($gallery->image && file_exists($imagePath))
                                    <img src="{{ asset('uploads/gallery/' . $gallery->image) }}" 
                                         alt="{{ $gallery->title }}" 
                                         class="w-24 h-16 object-cover rounded-lg">
                                @else
                                    <span class="text-gray-400 dark:text-gray-300">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="p-3 flex flex-wrap gap-2">
                                <a href="{{ route('galleries.edit', $gallery->id) }}" 
                                   class="px-3 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition">✏️ Edit</a>
                                <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-400 dark:text-gray-300">Belum ada galeri</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $galleries->links() }}
        </div>
    </div>
</div>
@endsection
