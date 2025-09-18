@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-blue-50 dark:bg-[#0a192f] transition-colors duration-500">

    <div class="bg-white dark:bg-[#112240] backdrop-blur-md border border-gray-200 dark:border-yellow-500/30 
                rounded-2xl shadow-xl p-8 w-full max-w-lg transition-all duration-500">
        
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">
            ✨ Edit Kamar ✨
        </h2>

        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
            @csrf @method('PUT')

            {{-- Nomor Kamar --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold mb-2 text-blue-600 dark:text-yellow-400">Nomor Kamar</label>
                <input type="text" name="room_number" value="{{ $room->room_number }}"
                       class="w-full border border-gray-300 dark:border-yellow-500/30 bg-gray-50 dark:bg-[#0a192f]/70 
                              text-gray-800 dark:text-white px-4 py-2 rounded-lg focus:outline-none 
                              focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
            </div>

            {{-- Tipe Kamar --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold mb-2 text-blue-600 dark:text-yellow-400">Tipe Kamar</label>
                <select name="room_type_id"
                        class="w-full border border-gray-300 dark:border-yellow-500/30 bg-gray-50 dark:bg-[#0a192f]/70 
                               text-gray-800 dark:text-white px-4 py-2 rounded-lg focus:outline-none 
                               focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" class="text-black" {{ $room->room_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold mb-2 text-blue-600 dark:text-yellow-400">Status</label>
                <select name="status"
                        class="w-full border border-gray-300 dark:border-yellow-500/30 bg-gray-50 dark:bg-[#0a192f]/70 
                               text-gray-800 dark:text-white px-4 py-2 rounded-lg focus:outline-none 
                               focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400">
                    <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="booked" {{ $room->status == 'booked' ? 'selected' : '' }}>Terbooking</option>
                </select>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between gap-3">
                <a href="{{ route('rooms.index') }}"
                   class="px-4 py-2 border border-gray-300 dark:border-yellow-500/30 
                          text-gray-600 dark:text-yellow-400 hover:text-blue-600 dark:hover:text-yellow-300 
                          hover:border-blue-500 dark:hover:border-yellow-400 rounded-lg transition">
                   Batal
                </a>
                <button type="submit"
                        class="bg-blue-600 dark:bg-yellow-500 text-white dark:text-black font-semibold 
                               px-5 py-2 rounded-lg shadow-md hover:scale-105 hover:shadow-lg 
                               transition duration-300">
                    Update
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
