@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-blue-50 dark:bg-[#0a192f] transition-colors duration-500">

    <div class="max-w-3xl mx-auto bg-white dark:bg-[#112240] backdrop-blur-md rounded-2xl shadow-xl p-8 border border-gray-200 dark:border-yellow-500/30">

        <h1 class="text-3xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">
            {{ isset($guest) ? '✏️ Edit Tamu' : '➕ Tambah Tamu' }}
        </h1>

        {{-- Error Validation --}}
        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg shadow bg-red-100 text-red-700 border border-red-300 
                        dark:bg-red-900/30 dark:text-red-300 dark:border-red-700/50">
                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" 
              action="{{ isset($guest) ? route('guests.update', $guest->id) : route('guests.store') }}" 
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf
            @if(isset($guest)) @method('PUT') @endif

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-blue-600 dark:text-yellow-400 mb-2">Nama</label>
                <input type="text" name="nama" 
                       value="{{ old('nama', $guest->nama ?? '') }}" 
                       class="w-full rounded-lg border border-gray-300 dark:border-yellow-500/40 
                              bg-gray-50 dark:bg-[#0a192f]/40 text-gray-900 dark:text-gray-100
                              px-3 py-2 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       placeholder="Nama Lengkap" required>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-blue-600 dark:text-yellow-400 mb-2">Email</label>
                <input type="email" name="email" 
                       value="{{ old('email', $guest->email ?? '') }}" 
                       class="w-full rounded-lg border border-gray-300 dark:border-yellow-500/40 
                              bg-gray-50 dark:bg-[#0a192f]/40 text-gray-900 dark:text-gray-100
                              px-3 py-2 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       placeholder="email@example.com" required>
            </div>

            {{-- Nomor HP --}}
            <div>
                <label class="block text-sm font-medium text-blue-600 dark:text-yellow-400 mb-2">Nomor HP</label>
                <input type="text" name="nomor_hp" 
                       value="{{ old('nomor_hp', $guest->nomor_hp ?? '') }}" 
                       class="w-full rounded-lg border border-gray-300 dark:border-yellow-500/40 
                              bg-gray-50 dark:bg-[#0a192f]/40 text-gray-900 dark:text-gray-100
                              px-3 py-2 focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                       placeholder="08xxxxxxxxxx" required>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-blue-600 dark:text-yellow-400 mb-2">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="w-full rounded-lg border border-gray-300 dark:border-yellow-500/40 
                                 bg-gray-50 dark:bg-[#0a192f]/40 text-gray-900 dark:text-gray-100
                                 px-3 py-2 focus:outline-none 
                                 focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400"
                          placeholder="Alamat lengkap..." required>{{ old('alamat', $guest->alamat ?? '') }}</textarea>
            </div>

            {{-- Foto Identitas --}}
            <div>
                <label class="block text-sm font-medium text-blue-600 dark:text-yellow-400 mb-2">Foto Kartu Identitas</label>
                <input type="file" name="foto_identitas" accept="image/*"
                       class="block w-full text-sm border border-gray-300 dark:border-yellow-500/40 rounded-lg cursor-pointer 
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0 
                              file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200
                              dark:file:bg-yellow-500/20 dark:file:text-yellow-400 dark:hover:file:bg-yellow-500/30" />
                
                @if(isset($guest) && $guest->foto_identitas)
                    <div class="mt-3">
                        <p class="text-sm text-blue-600 dark:text-yellow-400">Foto Saat Ini:</p>
                        <img src="{{ asset('storage/' . $guest->foto_identitas) }}" 
                             alt="Foto Identitas" 
                             class="w-32 rounded-lg shadow mt-2 border border-gray-300 dark:border-yellow-500/40">
                    </div>
                @endif
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-between pt-4">
                <button type="submit"
                        class="px-6 py-2 rounded-full shadow font-semibold transition
                               bg-blue-500 text-white hover:scale-105
                               dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                    Simpan
                </button>
                <a href="{{ route('guests.index') }}" 
                   class="text-sm text-blue-600 dark:text-yellow-400 hover:underline">
                   ← Kembali ke Daftar Tamu
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
