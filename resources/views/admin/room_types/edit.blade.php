@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 
            bg-blue-50 dark:bg-[#0a192f] transition-colors duration-500">

    <div class="w-full max-w-4xl 
                bg-white dark:bg-[#112240] 
                border border-gray-200 dark:border-yellow-500/30 
                rounded-2xl p-6 shadow-xl space-y-8 transition-all duration-500">

        <h2 class="text-3xl font-bold text-blue-600 dark:text-yellow-400 text-center">
            ✏️ Edit Tipe Kamar
        </h2>

        <form action="{{ route('room-types.update', $roomType->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama, Deskripsi, Harga --}}
            <div>
                <label class="block font-semibold text-blue-600 dark:text-yellow-400 mb-1" for="name">Nama Kamar</label>
                <input type="text" name="name" id="name" value="{{ old('name', $roomType->name) }}"
                       class="w-full border border-gray-300 dark:border-yellow-500/30 
                              bg-gray-50 dark:bg-[#0a192f]/70 
                              text-gray-800 dark:text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-semibold text-blue-600 dark:text-yellow-400 mb-1" for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full border border-gray-300 dark:border-yellow-500/30 
                                 bg-gray-50 dark:bg-[#0a192f]/70 
                                 text-gray-800 dark:text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400">{{ old('description', $roomType->description) }}</textarea>
            </div>

            <div>
                <label class="block font-semibold text-blue-600 dark:text-yellow-400 mb-1" for="price">Harga per malam (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $roomType->price) }}"
                       class="w-full border border-gray-300 dark:border-yellow-500/30 
                              bg-gray-50 dark:bg-[#0a192f]/70 
                              text-gray-800 dark:text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                @error('price') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
            
            {{-- Detail Kamar --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div>
                    <label for="capacity" class="block font-semibold text-blue-600 dark:text-yellow-400 mb-1">Kapasitas Tamu</label>
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $roomType->capacity) }}"
                           class="w-full border border-gray-300 dark:border-yellow-500/30 
                                  bg-gray-50 dark:bg-[#0a192f]/70 
                                  text-gray-800 dark:text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                </div>
                <div>
                    <label for="rating" class="block font-semibold text-blue-600 dark:text-yellow-400 mb-1">Rating (Bintang)</label>
                    <select id="rating" name="rating"
                            class="w-full border border-gray-300 dark:border-yellow-500/30 
                                   bg-gray-50 dark:bg-[#0a192f]/70 
                                   text-gray-800 dark:text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400">
                        <option value="">-- Pilih Rating --</option>
                        @for($i=1; $i<=5; $i++)
                            <option value="{{ $i }}" @if(old('rating', $roomType->rating) == $i) selected @endif>{{ $i }} Bintang</option>
                        @endfor
                    </select>
                </div>
            </div>

            {{-- Opsi Boolean --}}
            <div class="flex items-center space-x-6 pt-2">
                 <label for="is_popular" class="flex items-center space-x-2 text-gray-700 dark:text-white/90 cursor-pointer">
                    <input type="checkbox" id="is_popular" name="is_popular" value="1" @if(old('is_popular', $roomType->is_popular)) checked @endif
                           class="w-4 h-4 text-blue-600 dark:text-yellow-500 rounded focus:ring-blue-500 dark:focus:ring-yellow-400">
                    <span>Jadikan Populer</span>
                </label>
                <label for="includes_breakfast" class="flex items-center space-x-2 text-gray-700 dark:text-white/90 cursor-pointer">
                    <input type="checkbox" id="includes_breakfast" name="includes_breakfast" value="1" @if(old('includes_breakfast', $roomType->includes_breakfast)) checked @endif
                           class="w-4 h-4 text-blue-600 dark:text-yellow-500 rounded focus:ring-blue-500 dark:focus:ring-yellow-400">
                    <span>Termasuk Sarapan</span>
                </label>
            </div>
            
            {{-- Fasilitas Kamar --}}
            <div>
                <label class="block font-semibold text-blue-600 dark:text-yellow-400 mb-2">Fasilitas Kamar</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-gray-700 dark:text-white/90">
                    @php($checkedFacilities = old('facilities', $roomType->facilities->pluck('id')->toArray()))
                    @forelse($facilities as $facility)
                        <label for="facility-{{ $facility->id }}" 
                               class="flex items-center space-x-2 border border-gray-300 dark:border-yellow-500/30 
                                      bg-gray-50 dark:bg-[#0a192f]/50 rounded-lg p-3 cursor-pointer hover:bg-blue-50 dark:hover:bg-yellow-500/10 transition">
                            <input type="checkbox" id="facility-{{ $facility->id }}" name="facilities[]" value="{{ $facility->id }}"
                                   @if(in_array($facility->id, $checkedFacilities)) checked @endif
                                   class="w-4 h-4 text-blue-600 dark:text-yellow-500 rounded focus:ring-blue-500 dark:focus:ring-yellow-400">
                            <span>{{ $facility->name }}</span>
                        </label>
                    @empty
                        <p class="col-span-full text-center text-gray-400">Belum ada data fasilitas.</p>
                    @endforelse
                </div>
            </div>

            {{-- Foto Baru --}}
            <div>
                <label class="block font-semibold text-blue-600 dark:text-yellow-400 mb-1">Tambah Foto Baru (opsional)</label>
                <input type="file" name="photos[]" multiple 
                       class="block w-full text-sm text-gray-700 dark:text-white/80 
                              file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 
                              file:bg-blue-600 dark:file:bg-yellow-500 
                              file:text-white dark:file:text-black 
                              hover:file:bg-blue-500 dark:hover:file:bg-yellow-400 transition" />
            </div>

            <div class="flex justify-center pt-4">
                <button type="submit" 
                        class="bg-blue-600 dark:bg-yellow-500 text-white dark:text-black font-semibold 
                               px-6 py-2 rounded-full hover:scale-105 hover:shadow-lg transition duration-300">
                    Update
                </button>
            </div>
        </form>

        {{-- Foto Saat Ini --}}
        @if($roomType->photos->isNotEmpty())
        <div class="border-t border-gray-200 dark:border-yellow-500/20 pt-6">
            <h3 class="text-xl font-semibold text-blue-600 dark:text-yellow-400 mb-4">Foto Saat Ini</h3>
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                @foreach($roomType->photos as $photo)
                    <div class="relative group">
                        <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto Kamar" class="rounded-lg object-cover aspect-square">
                        <form action="{{ route('admin.photos.destroy', $photo->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="absolute top-1 right-1 bg-red-600/80 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
