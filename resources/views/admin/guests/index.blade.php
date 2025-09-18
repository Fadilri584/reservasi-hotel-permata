@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-blue-50 dark:bg-[#0a192f] text-gray-800 dark:text-gray-100 transition-colors duration-500">

    <div class="max-w-6xl mx-auto bg-white dark:bg-[#112240] backdrop-blur-md border border-gray-200 dark:border-yellow-500/30 rounded-3xl shadow-xl p-6 transition-all duration-500">

        <h1 class="text-3xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">
            🏨 Daftar Tamu
        </h1>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-xl shadow transition duration-300 
                        bg-green-100 text-green-700 
                        dark:bg-green-700 dark:text-white">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="mb-4 text-center">
            <a href="{{ route('guests.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2 rounded-full shadow-md font-medium transition
                      bg-blue-500 text-white hover:scale-105 
                      dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                <i class="fas fa-plus"></i> Tambah Tamu
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl shadow border border-gray-200 dark:border-yellow-500/30 bg-white dark:bg-[#0a192f]/70 transition-colors">
            <table class="min-w-full text-sm text-left border-collapse">
                <thead class="bg-blue-100 dark:bg-[#112240] border-b border-gray-300 dark:border-yellow-500/40">
                    <tr class="text-blue-700 dark:text-yellow-400">
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">No HP</th>
                        <th class="p-4">Alamat</th>
                        <th class="p-4">Identitas</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($guests as $guest)
                        <tr class="border-b border-gray-200 dark:border-yellow-500/20 hover:bg-blue-50 dark:hover:bg-yellow-500/10 transition">
                            <td class="p-4">{{ $guest->nama }}</td>
                            <td class="p-4">{{ $guest->email }}</td>
                            <td class="p-4">{{ $guest->nomor_hp }}</td>
                            <td class="p-4">{{ $guest->alamat }}</td>
                            <td class="p-4">
                                @if($guest->foto_identitas)
                                    <img 
                                        src="{{ asset('storage/' . $guest->foto_identitas) }}" 
                                        alt="Identitas" 
                                        class="w-16 h-auto rounded-lg shadow cursor-pointer"
                                        @click="$dispatch('open-modal', { image: '{{ asset('storage/' . $guest->foto_identitas) }}' })">
                                @else
                                    <span class="text-gray-500 dark:text-gray-400 italic">Tidak Ada</span>
                                @endif
                            </td>
                            <td class="p-4 space-x-3">
                                <a href="{{ route('guests.edit', $guest->id) }}"
                                   class="text-blue-600 dark:text-yellow-400 hover:underline">
                                    ✏️
                                </a>
                                <form action="{{ route('guests.destroy', $guest->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus tamu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-blue-400 dark:text-yellow-400">
                                Belum ada data tamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Preview Foto --}}
<div x-data="{ show: false, image: '' }"
     x-on:open-modal.window="show = true; image = $event.detail.image"
     x-show="show"
     class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center"
     style="display: none"
     @click.self="show = false">
    <img :src="image" class="max-h-[80vh] max-w-3xl rounded shadow-lg border-4 border-yellow-400">
    <button @click="show = false" class="absolute top-6 right-6 text-yellow-400 text-4xl font-bold">&times;</button>
</div>
@endsection
