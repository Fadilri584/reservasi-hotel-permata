@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-blue-600 dark:text-yellow-400">
            🏨 Daftar Fasilitas
        </h1>
        <a href="{{ route('facilities.create') }}" 
           class="px-5 py-2 rounded-full shadow font-semibold transition
                  bg-blue-500 text-white hover:scale-105 hover:bg-blue-600
                  dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
            + Tambah Fasilitas
        </a>
    </div>

    {{-- TABEL --}}
    <div class="overflow-x-auto rounded-2xl shadow-xl border 
                border-gray-200 bg-white 
                dark:border-yellow-500/30 dark:bg-[#112240] backdrop-blur-md">

        <table class="min-w-full text-left text-gray-800 dark:text-gray-100">
            <thead class="bg-gray-100 dark:bg-[#0a192f]/70 border-b 
                          border-gray-300 dark:border-yellow-500/30">
                <tr>
                    <th class="p-4 text-center text-blue-600 dark:text-yellow-400">No</th>
                    <th class="p-4 text-blue-600 dark:text-yellow-400">Ikon</th>
                    <th class="p-4 text-blue-600 dark:text-yellow-400">Nama</th>
                    <th class="p-4 text-blue-600 dark:text-yellow-400">Diterapkan pada Kamar</th>
                    <th class="p-4 text-center text-blue-600 dark:text-yellow-400">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($facilities as $facility)
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition border-b 
                           border-gray-200 dark:border-white/10 last:border-b-0">
                    
                    {{-- No --}}
                    <td class="p-4 text-center">{{ $loop->iteration }}</td>
                    
                    {{-- Ikon --}}
                    <td class="p-4">
                        @if($facility->icon_svg)
                            <div class="w-6 h-6 text-blue-500 dark:text-yellow-400">
                                {!! $facility->icon_svg !!}
                            </div>
                        @else
                            <span class="text-gray-400 italic text-xs">--</span>
                        @endif
                    </td>

                    {{-- Nama --}}
                    <td class="p-4 font-medium">{{ $facility->name }}</td>

                    {{-- Diterapkan --}}
                    <td class="p-4">
                        @forelse($facility->roomTypes as $type)
                            <span class="inline-block px-2 py-1 text-xs rounded-full mr-1 mb-1
                                         bg-blue-100 text-blue-600
                                         dark:bg-yellow-500/20 dark:text-yellow-400">
                                {{ $type->name }}
                            </span>
                        @empty
                            <span class="text-gray-400 italic text-xs">Belum diterapkan</span>
                        @endforelse
                    </td>

                    {{-- Aksi --}}
                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('facilities.edit', $facility->id) }}" 
                           class="px-3 py-1 rounded-full text-sm font-medium transition
                                  bg-blue-500 text-white hover:bg-blue-600
                                  dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('facilities.destroy', $facility->id) }}" 
                              method="POST" class="inline" 
                              onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="px-3 py-1 rounded-full text-sm font-medium transition
                                           bg-red-600 text-white hover:bg-red-700">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" 
                        class="text-center p-6 text-gray-500 dark:text-gray-400">
                        Belum ada fasilitas yang ditambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
