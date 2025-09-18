@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-8 bg-white dark:bg-[#0f172a] transition-colors duration-300">

    <h2 class="text-3xl font-bold mb-8 text-center text-blue-700 dark:text-blue-300">✏️ Edit Booking</h2>

    <form action="{{ route('bookings.update', $booking->id) }}" method="POST" 
          class="space-y-6 max-w-2xl mx-auto bg-blue-50 dark:bg-blue-900/40 backdrop-blur-md p-6 rounded-3xl shadow-xl border border-blue-200 dark:border-blue-800 text-gray-900 dark:text-gray-100 transition-colors duration-300">
        @csrf
        @method('PUT')

        {{-- PAYMENT DETAIL (hidden, supaya validasi berhasil) --}}
        <input type="hidden" name="payment_detail_id" value="{{ $booking->payment_detail_id }}">

        {{-- PILIH KAMAR --}}
        <div>
            <label class="block font-semibold text-blue-700 dark:text-blue-300 mb-2">Pilih Kamar</label>
            <select name="room_id" 
                    class="w-full border border-blue-300 dark:border-blue-700 px-3 py-2 rounded-lg bg-white dark:bg-[#1e293b] text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ $room->id == $booking->room_id ? 'selected' : '' }}>
                        {{ $room->roomType->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TANGGAL --}}
        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block font-semibold text-blue-700 dark:text-blue-300 mb-2">Check-in</label>
                <input type="date" name="check_in" value="{{ $booking->check_in }}" 
                       class="w-full border border-blue-300 dark:border-blue-700 px-3 py-2 rounded-lg bg-white dark:bg-[#1e293b] text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
            </div>
            <div class="flex-1">
                <label class="block font-semibold text-blue-700 dark:text-blue-300 mb-2">Check-out</label>
                <input type="date" name="check_out" value="{{ $booking->check_out }}" 
                       class="w-full border border-blue-300 dark:border-blue-700 px-3 py-2 rounded-lg bg-white dark:bg-[#1e293b] text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
            </div>
        </div>

        {{-- STATUS --}}
        <div>
            <label class="block font-semibold text-blue-700 dark:text-blue-300 mb-2">Status</label>
            <select name="status" 
                    class="w-full border border-blue-300 dark:border-blue-700 px-3 py-2 rounded-lg bg-white dark:bg-[#1e293b] text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required>
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        {{-- TOMBOL --}}
        <div class="text-center">
            <button type="submit" 
                    class="bg-gradient-to-r from-blue-500 to-blue-600 dark:from-blue-400 dark:to-blue-500 text-white px-8 py-2 rounded-full shadow-lg hover:scale-105 hover:shadow-blue-400/50 transform transition">
                💾 Update Booking
            </button>
        </div>
    </form>
</div>
@endsection
