@extends('admin.layouts.app')

@section('content')
<div x-data="{ open: false, image: '' }" 
     class="min-h-screen p-6 bg-blue-50 dark:bg-[#0a192f] transition-colors duration-500 flex flex-col items-center">

    <div class="w-full max-w-7xl bg-white dark:bg-[#112240] backdrop-blur-md 
                border border-gray-200 dark:border-yellow-500/30 
                rounded-2xl p-6 shadow-xl transition-all duration-500">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-blue-600 dark:text-yellow-400">Tipe Kamar</h2>
            <a href="{{ route('room-types.create') }}" 
               class="px-4 py-2 bg-blue-600 dark:bg-yellow-500 text-white dark:text-black 
                      rounded shadow-md hover:scale-105 transition duration-300">
                + Tambah
            </a>
        </div>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="mb-6 px-4 py-3 bg-green-500/20 border border-green-500 text-green-700 
                        dark:bg-green-500/10 dark:text-green-400 rounded shadow">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- List Room Types --}}
        @if($roomTypes->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($roomTypes as $roomType)
            <div class="bg-gray-50 dark:bg-[#0a192f]/70 rounded-2xl shadow hover:shadow-lg 
                        transition duration-300 overflow-hidden border border-gray-200 dark:border-yellow-500/20">
                
                {{-- Content --}}
                <div class="p-4">
                    <h3 class="text-xl font-semibold text-blue-600 dark:text-yellow-400 mb-1">{{ $roomType->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-2">{{ $roomType->description }}</p>
                    <p class="mt-2 text-blue-600 dark:text-yellow-400 font-bold">
                        Rp {{ number_format($roomType->price, 0, ',', '.') }} / malam
                    </p>
                </div>

                {{-- Photos --}}
                @if($roomType->photos->count())
                <div class="grid grid-cols-2 gap-1 px-4 pb-4">
                    @foreach($roomType->photos->take(4) as $photo)
                        <img 
                            src="{{ asset('storage/' . $photo->photo_path) }}" 
                            alt="Foto Kamar" 
                            class="rounded object-cover h-24 w-full cursor-pointer 
                                   border border-gray-200 dark:border-yellow-500/30"
                            @click="open = true; image = '{{ asset('storage/' . $photo->photo_path) }}'"
                        >
                    @endforeach
                </div>
                @else
                <div class="px-4 pb-4 text-gray-400 dark:text-gray-500 italic text-sm">Belum ada foto</div>
                @endif

                {{-- Actions --}}
                <div class="border-t border-gray-200 dark:border-yellow-500/30 
                            px-4 py-3 flex justify-between items-center bg-gray-100 dark:bg-[#112240]">
                    <a href="{{ route('room-types.edit', $roomType->id) }}" 
                       class="text-blue-600 dark:text-yellow-400 hover:underline text-sm font-medium">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('room-types.destroy', $roomType->id) }}" method="POST" 
                          onsubmit="return confirm('Hapus tipe kamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-red-500 hover:text-red-600 text-sm font-medium">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
            <div class="text-center text-gray-600 dark:text-gray-400 mt-10">
                <p class="text-lg">Belum ada tipe kamar yang ditambahkan.</p>
            </div>
        @endif

        {{-- Modal Preview Foto --}}
        <div 
            x-show="open" 
            style="display: none;" 
            class="fixed inset-0 bg-black/80 flex items-center justify-center z-50"
            @click.self="open = false"
        >
            <img :src="image" class="max-w-3xl max-h-[80vh] rounded shadow-lg border-4 border-yellow-400" alt="Preview Foto">
            <button @click="open = false" class="absolute top-6 right-6 text-yellow-400 text-3xl font-bold">&times;</button>
        </div>

    </div>
</div>
@endsection
