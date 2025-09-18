@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-blue-50 dark:bg-[#0a192f] text-gray-800 dark:text-gray-100 transition-colors duration-500">

    <div x-data="{ tab: 'kamar' }"
         class="bg-white dark:bg-[#112240] backdrop-blur-md border border-gray-200 dark:border-yellow-500/30 rounded-3xl shadow-xl p-6 max-w-6xl mx-auto transition-all duration-500">

        {{-- Tabs Navigation --}}
        <div class="mb-6 border-b border-gray-300 dark:border-yellow-500/40">
            <nav class="flex space-x-4">
                <button @click="tab = 'kamar'"
                    :class="tab === 'kamar' ? 'border-b-2 border-blue-600 dark:border-yellow-400 text-blue-600 dark:text-yellow-400' : 'text-blue-500/70 dark:text-yellow-500/70 hover:text-blue-600 dark:hover:text-yellow-400'"
                    class="px-4 py-2 text-sm font-medium transition duration-200">
                    Daftar Kamar
                </button>
                <button @click="tab = 'tipe'"
                    :class="tab === 'tipe' ? 'border-b-2 border-blue-600 dark:border-yellow-400 text-blue-600 dark:text-yellow-400' : 'text-blue-500/70 dark:text-yellow-500/70 hover:text-blue-600 dark:hover:text-yellow-400'"
                    class="px-4 py-2 text-sm font-medium transition duration-200">
                    Tipe Kamar
                </button>
            </nav>
        </div>

        {{-- Tab Kamar --}}
        <div x-show="tab === 'kamar'" class="transition-opacity duration-300 ease-in-out">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-blue-600 dark:text-yellow-400">🏨 Daftar Kamar</h2>
                <a href="{{ route('rooms.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2 bg-blue-500 text-white rounded-full shadow-md hover:scale-105 transition
                          dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                    <i class="fas fa-plus"></i> Tambah Kamar
                </a>
            </div>

            {{-- Form Filter & Search --}}
            <form action="{{ route('rooms.index') }}" method="GET" class="mb-6">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Cari Nomor Kamar -->
                    <input type="text" name="room_number" value="{{ request('room_number') }}"
                        placeholder="Cari Nomor Kamar..." 
                        class="border rounded-lg px-3 py-2 w-full dark:bg-[#0a192f] dark:border-yellow-500/40">

                    <!-- Filter Tipe Kamar -->
                    <select name="room_type_id" class="border rounded-lg px-3 py-2 w-full dark:bg-[#0a192f] dark:border-yellow-500/40">
                        <option value="">-- Semua Tipe --</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ request('room_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>

                   

                    <!-- Filter Status -->
                    <select name="status" class="border rounded-lg px-3 py-2 w-full dark:bg-[#0a192f] dark:border-yellow-500/40">
                        <option value="">-- Semua Status --</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                     
                    </select>

                    <div class="flex space-x-2 mt-4">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 dark:bg-yellow-500 dark:text-black">
                        🔍 Cari
                    </button>
                    <a href="{{ route('rooms.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">
                        ❌ Reset
                    </a>
                </div>
                </div>

            </form>

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-xl shadow dark:bg-green-700 dark:text-white">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto rounded-2xl shadow border border-gray-200 dark:border-yellow-500/30 bg-white dark:bg-[#0a192f]/70 transition-colors">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead class="bg-blue-100 dark:bg-[#112240] border-b border-gray-300 dark:border-yellow-500/40">
                        <tr class="text-blue-700 dark:text-yellow-400">
                            <th class="p-4">No</th>
                            <th class="p-4">Nomor Kamar</th>
                            <th class="p-4">Tipe Kamar</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                        <tr class="border-b border-gray-200 dark:border-yellow-500/20 hover:bg-blue-50 dark:hover:bg-yellow-500/10 transition">
                            <td class="p-4">{{ $loop->iteration }}</td>
                            <td class="p-4">{{ $room->room_number }}</td>
                            <td class="p-4">{{ $room->roomType->name }}</td>
                            <td class="p-4 capitalize">{{ $room->status }}</td>
                            <td class="p-4 space-x-3">
                                <a href="{{ route('rooms.edit', $room->id) }}" 
                                   class="text-blue-600 dark:text-yellow-400 hover:underline">
                                    ✏️
                                </a>
                                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-blue-400 dark:text-yellow-400">Belum ada data kamar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $rooms->links() }}
            </div>
        </div>

        {{-- Tab Tipe Kamar --}}
        <div x-show="tab === 'tipe'" class="mt-6 transition-opacity duration-300 ease-in-out">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-blue-600 dark:text-yellow-400">📂 Tipe Kamar</h2>
                <a href="{{ route('room-types.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2 bg-blue-500 text-white rounded-full shadow-md hover:scale-105 transition
                          dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                    <i class="fas fa-plus"></i> Tambah Tipe
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($roomTypes as $roomType)
                <div class="bg-white dark:bg-[#0a192f]/70 border border-gray-200 dark:border-yellow-500/30 rounded-xl shadow hover:shadow-md transition p-4">
                    <h3 class="text-lg font-semibold text-blue-600 dark:text-yellow-400">{{ $roomType->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mt-1">{{ $roomType->description }}</p>
                    <p class="text-blue-600 dark:text-yellow-400 font-bold mt-2">Rp {{ number_format($roomType->price, 0, ',', '.') }}</p>

                    @if ($roomType->photos->count())
                        <div class="grid grid-cols-2 gap-2 mt-3">
                            @foreach ($roomType->photos->take(4) as $photo)
                                <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto Kamar"
                                    class="h-24 w-full object-cover rounded-lg cursor-pointer"
                                    @click="$dispatch('open-modal', { image: '{{ asset('storage/' . $photo->photo_path) }}' })">
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 space-x-3">
                        <a href="{{ route('room-types.edit', $roomType->id) }}" class="inline-flex items-center gap-1 text-blue-600 dark:text-yellow-400 hover:underline">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('room-types.destroy', $roomType->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus tipe kamar ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1 text-red-600 dark:text-red-400 hover:underline">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                    <p class="text-blue-400 dark:text-yellow-400 col-span-3">Belum ada tipe kamar.</p>
                @endforelse
            </div>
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
