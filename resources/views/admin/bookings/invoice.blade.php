@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-10 bg-gradient-to-b from-indigo-100 via-indigo-50 to-pink-100 rounded-3xl">

    <div class="max-w-4xl mx-auto bg-white/90 rounded-2xl shadow-lg p-8">
        <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-indigo-700">Hotel Permata</h1>
                <p class="text-sm text-gray-500">Jambi, Bangko</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-semibold text-gray-700">INVOICE</h2>
                <p class="text-sm text-gray-500">#INV{{ $booking->id }}</p>
                <p class="text-sm text-gray-500">{{ now()->format('d M Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 text-sm">
            <div>
                <h3 class="font-semibold text-indigo-800 mb-2">Data Tamu</h3>
                <p><strong>Nama:</strong> {{ $booking->guest->nama ?? '-' }}</p>
                <p><strong>Email:</strong> {{ $booking->guest->email ?? '-' }}</p>
                <p><strong>Nomor HP:</strong> {{ $booking->guest->telepon ?? $booking->guest->nomor_hp ?? '-' }}</p>
            </div>
            <div>
                <h3 class="font-semibold text-indigo-800 mb-2">Detail Pemesanan</h3>
                <p><strong>Kamar:</strong> {{ $booking->room->roomType->name ?? '-' }}</p>
                <p><strong>Harga/Malam:</strong> Rp {{ number_format($booking->room->roomType->price ?? 0, 0, ',', '.') }}</p>
                <p><strong>Check-in:</strong> {{ $booking->check_in ?? '-' }}</p>
                <p><strong>Check-out:</strong> {{ $booking->check_out ?? '-' }}</p>
                <p><strong>Total Malam:</strong> 
                    @if($booking->check_in && $booking->check_out)
                        {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }} malam
                    @else
                        -
                    @endif
                </p>
            </div>
        </div>

        <div class="mt-6 border-t border-gray-200 pt-4">
            <h3 class="text-lg font-semibold text-indigo-800 mb-4">Pembayaran</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 text-sm">
                <p>
                    <strong>Metode Pembayaran:</strong> 
                    @php
                        $paymentMethod = optional($booking->paymentDetail)->method;
                    @endphp
                    {{ $paymentMethod->name ?? 'Transfer' }} - 
                    {{ optional($booking->paymentDetail)->provider_name ?? '-' }} 
                    ({{ optional($booking->paymentDetail)->account_number ?? '-' }})
                </p>

                <p>
                    <strong>Status:</strong> 
                    @if($booking->status === 'approved')
                        <span class="text-green-600 font-semibold">Disetujui</span>
                    @elseif($booking->status === 'pending')
                        <span class="text-yellow-600 font-semibold">Menunggu</span>
                    @else
                        <span class="text-red-600 font-semibold">Ditolak</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="mt-6 text-right border-t border-gray-200 pt-4">
            <p class="text-xl font-bold text-indigo-700">Total: Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</p>
        </div>

        <div class="flex justify-center mt-8 gap-4">
            <a href="{{ route('bookings.invoice.pdf', $booking->id) }}" class="inline-block px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                🧾 Cetak PDF Invoice
            </a>
            <a href="{{ route('bookings.index') }}" class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                ← Kembali ke Daftar Booking
            </a>
        </div>
    </div>
</div>
@endsection
