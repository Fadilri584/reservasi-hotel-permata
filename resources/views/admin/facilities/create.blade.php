@extends('admin.layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen p-6 md:p-10 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">

    <form action="{{ route('facilities.store') }}" method="POST"
          class="space-y-6 bg-white dark:bg-[#112240] backdrop-blur-md p-6 rounded-2xl shadow-xl border 
                 border-gray-200 dark:border-yellow-500/30 max-w-2xl w-full transition">
        @csrf

        {{-- Header --}}
        <h2 class="text-3xl font-bold mb-8 text-center text-blue-600 dark:text-yellow-400">
            ➕ Tambah Fasilitas
        </h2>

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 border border-red-300 p-4 rounded-xl mb-6
                        dark:bg-red-900/30 dark:text-red-300 dark:border-red-700/50">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Nama Fasilitas --}}
        <div>
            <label for="name" class="block font-semibold mb-2 text-blue-600 dark:text-yellow-400">
                Nama Fasilitas
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                   class="w-full border rounded-lg px-4 py-2 
                          border-gray-300 bg-gray-50 text-gray-800
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                          dark:border-yellow-500/40 dark:bg-[#0a192f] dark:text-white 
                          dark:focus:ring-yellow-400 dark:focus:border-yellow-400" required>
        </div>

        {{-- Kode Ikon SVG --}}
        <div>
            <label for="icon_svg" class="block font-semibold mb-2 text-blue-600 dark:text-yellow-400">
                Kode Ikon SVG
            </label>
            <textarea name="icon_svg" id="icon_svg" rows="4"
                      class="w-full border rounded-lg px-4 py-2 font-mono text-sm
                             border-gray-300 bg-gray-50 text-gray-800
                             focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                             dark:border-yellow-500/40 dark:bg-[#0a192f] dark:text-white 
                             dark:focus:ring-yellow-400 dark:focus:border-yellow-400">{{ old('icon_svg') }}</textarea>
            <small class="text-gray-500 dark:text-gray-400">
                Salin & tempel kode SVG dari 
                <a href="https://heroicons.com/" target="_blank" 
                   class="underline hover:text-blue-600 dark:hover:text-yellow-400">Heroicons</a>. 
                Tambahkan class contoh: <code>class="w-5 h-5 mr-1.5"</code>
            </small>
        </div>

        {{-- Tipe Kamar --}}
        <div>
            <label class="block font-semibold mb-2 text-blue-600 dark:text-yellow-400">
                Terapkan ke Tipe Kamar
            </label>
            <select name="room_type_ids[]" multiple
                    class="w-full border rounded-lg px-4 py-2
                           border-gray-300 bg-gray-50 text-gray-800
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                           dark:border-yellow-500/40 dark:bg-[#0a192f] dark:text-white
                           dark:focus:ring-yellow-400 dark:focus:border-yellow-400">
                @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}" class="bg-white dark:bg-[#112240]">
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-gray-500 dark:text-gray-400">
                Tekan Ctrl (Cmd di Mac) untuk memilih lebih dari satu tipe kamar.
            </small>
        </div>

        {{-- Tombol --}}
        <div class="pt-4 flex justify-center space-x-6">
            <button type="submit"
                    class="px-6 py-2 rounded-full shadow font-semibold transition
                           bg-blue-500 text-white hover:scale-105 hover:bg-blue-600
                           dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                💾 Simpan
            </button>
            <a href="{{ route('facilities.index') }}"
               class="self-center text-gray-600 hover:text-blue-600 underline
                      dark:text-gray-300 dark:hover:text-yellow-400">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
