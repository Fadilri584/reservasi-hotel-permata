@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-8 bg-blue-50 text-gray-800 dark:bg-[#0a192f] dark:text-gray-100 min-h-screen transition-colors duration-500">
    <!-- Wrapper -->
    <div class="bg-white dark:bg-[#112240] rounded-[40px] p-6 md:p-10 shadow-xl border border-gray-200 dark:border-yellow-500/30 transition-colors duration-500">
        
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">
            <h2 class="text-3xl font-bold text-blue-600 dark:text-yellow-400">📜 Daftar Booking</h2>
            <a href="{{ route('bookings.create') }}" 
               class="px-5 py-2 bg-blue-500 text-white dark:bg-yellow-500 dark:text-black rounded-full shadow-md hover:shadow-lg hover:scale-105 transform transition">
                + Tambah Booking
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 dark:bg-green-700 dark:text-white rounded-xl shadow">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="overflow-auto rounded-[30px] shadow-xl border border-gray-200 dark:border-yellow-500/20 bg-white dark:bg-[#0a192f]/70 backdrop-blur-sm transition-colors duration-500">
            <table class="min-w-full text-left">
                <thead class="bg-blue-100 dark:bg-[#112240] border-b border-gray-300 dark:border-yellow-500/40">
                    <tr class="text-blue-700 dark:text-yellow-400">
                        <th class="p-4">Tamu</th>
                        <th class="p-4">Kamar</th>
                        <th class="p-4">Check-in</th>
                        <th class="p-4">Check-out</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Bukti Pembayaran</th>
                        <th class="p-4">Invoice</th>
                        <th class="p-4">Aksi</th>
                        <th class="p-4">Lainnya</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr class="border-b border-gray-200 dark:border-yellow-500/20 hover:bg-blue-50 dark:hover:bg-yellow-500/10 transition">
                            <td class="p-4 font-semibold">{{ $booking->guest->nama }}</td>
                            <td class="p-4">{{ $booking->room->roomType->name }}</td>
                            <td class="p-4">{{ $booking->check_in }}</td>
                            <td class="p-4">{{ $booking->check_out }}</td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm
                                    {{ $booking->status === 'approved' ? 'bg-green-500 text-white' : ($booking->status === 'rejected' ? 'bg-red-500 text-white' : 'bg-yellow-400 text-black') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if ($booking->payment_proof)
                                    <a href="{{ asset('storage/' . $booking->payment_proof) }}" 
                                       target="_blank"
                                       class="underline text-blue-600 dark:text-yellow-400 hover:opacity-80 transition">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">Belum ada</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if ($booking->invoice_url)
                                    <a href="{{ $booking->invoice_url }}" target="_blank" 
                                       class="underline text-blue-600 dark:text-yellow-400 hover:opacity-80 transition">
                                        Unduh
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">Belum ada</span>
                                @endif
                            </td>
                            <td class="p-4 space-y-2">
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('bookings.approve', $booking->id) }}" method="POST" class="inline">
                                        @csrf @method('PUT')
                                        <button type="submit" class="px-4 py-1 bg-green-500 text-white rounded-full hover:bg-green-600 transition text-sm">
                                            ✅ Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('bookings.reject', $booking->id) }}" method="POST" class="inline">
                                        @csrf @method('PUT')
                                        <button type="submit" class="px-4 py-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition text-sm">
                                            ❌ Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="text-sm text-gray-500 dark:text-gray-300">✔️ Sudah divalidasi</span>
                                @endif
                            </td>
                            <td class="p-4 space-x-2">
                                <a href="{{ route('bookings.edit', $booking->id) }}" 
                                   class="px-4 py-1 bg-blue-500 text-white dark:bg-yellow-500 dark:text-black rounded-full hover:bg-blue-600 dark:hover:bg-yellow-400 transition text-sm">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-4 py-1 bg-gray-400 text-black dark:bg-gray-700 dark:text-white rounded-full hover:bg-gray-500 dark:hover:bg-gray-900 transition text-sm">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
