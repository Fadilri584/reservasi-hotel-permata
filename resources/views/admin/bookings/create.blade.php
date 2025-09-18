@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-4 md:p-8 bg-blue-50 text-gray-800 dark:bg-[#0a192f] dark:text-gray-100 transition-colors duration-500">
    <h2 class="text-3xl font-bold mb-6 text-center text-blue-600 dark:text-yellow-400">📝 Form Booking</h2>

    @if(session('error'))
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 dark:bg-red-700 dark:text-white font-semibold rounded-lg max-w-xl mx-auto">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" 
          class="space-y-4 bg-white dark:bg-[#112240] backdrop-blur-sm p-6 rounded-xl max-w-3xl mx-auto shadow-xl border border-gray-200 dark:border-yellow-500/30 transition-colors duration-500">
        @csrf

        {{-- PILIH TAMU --}}
        <div>
            <label class="font-medium text-blue-600 dark:text-yellow-400">Tipe Tamu</label>
            <select name="guest_option" id="guest_option" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" required>
                <option value="">-- Pilih --</option>
                <option value="old">Tamu Lama</option>
                <option value="new">Tamu Baru</option>
            </select>
        </div>

        {{-- TAMU LAMA --}}
        <div id="old_guest_section" class="hidden">
            <label class="font-medium text-blue-600 dark:text-yellow-400">Pilih Tamu Lama</label>
            <select name="guest_id" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300">
                <option value="">-- Pilih Tamu --</option>
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}">{{ $guest->nama }} - {{ $guest->email }}</option>
                @endforeach
            </select>
        </div>

        {{-- TAMU BARU --}}
        <div id="new_guest_section" class="hidden space-y-3">
            <div>
                <label class="font-medium text-blue-600 dark:text-yellow-400">Nama</label>
                <input type="text" name="nama" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" />
            </div>
            <div>
                <label class="font-medium text-blue-600 dark:text-yellow-400">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" />
            </div>
            <div>
                <label class="font-medium text-blue-600 dark:text-yellow-400">No HP</label>
                <input type="text" name="nomor_hp" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" />
            </div>
            <div>
                <label class="font-medium text-blue-600 dark:text-yellow-400">Alamat</label>
                <textarea name="alamat" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300"></textarea>
            </div>
            <div>
                <label class="font-medium text-blue-600 dark:text-yellow-400">Upload Identitas</label>
                <input type="file" name="foto_identitas" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" />
            </div>
        </div>

        {{-- PILIH KAMAR --}}
        <div>
            <label class="font-medium text-blue-600 dark:text-yellow-400">Pilih Kamar</label>
            <select name="room_id" id="room_id" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" required>
                <option value="">-- Pilih Kamar --</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" data-price="{{ $room->roomType->price }}">
                        {{ $room->roomType->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- HARGA & TOTAL --}}
        <div>
            <label class="font-medium text-blue-600 dark:text-yellow-400">Harga per Malam</label>
            <input type="text" id="harga_permalam" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-gray-100 dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" readonly>
        </div>

        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="font-medium text-blue-600 dark:text-yellow-400">Check-in</label>
                <input type="date" name="check_in" id="check_in" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-gray-100 dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" required>
            </div>
            <div class="flex-1">
                <label class="font-medium text-blue-600 dark:text-yellow-400">Check-out</label>
                <input type="date" name="check_out" id="check_out" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-gray-100 dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" required>
            </div>
        </div>

        <div>
            <label class="font-medium text-blue-600 dark:text-yellow-400">Total Harga</label>
            <input type="text" name="total_price" id="total_price" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-gray-100 dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" readonly>
        </div>

        {{-- METODE PEMBAYARAN --}}
        <div>
            <label class="font-medium text-blue-600 dark:text-yellow-400">Metode Pembayaran</label>
            <select name="payment_detail_id" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300" required>
                <option value="">-- Pilih Metode --</option>
                @php
                    $grouped = $paymentDetail->groupBy(fn($item) => $item->method->name);
                @endphp
                @foreach ($grouped as $methodName => $details)
                    <optgroup label="{{ $methodName }}">
                        @foreach ($details as $detail)
                            <option value="{{ $detail->id }}">
                                {{ $detail->provider_name }} ({{ $detail->account_number }})
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        {{-- BUKTI BAYAR --}}
        <div>
            <label class="font-medium text-blue-600 dark:text-yellow-400">Upload Bukti Pembayaran</label>
            <input type="file" name="payment_proof" class="w-full border border-gray-300 dark:border-yellow-500/30 rounded px-3 py-2 bg-white dark:bg-[#0a192f] text-gray-700 dark:text-yellow-300">
        </div>

        <div class="text-center">
            <button type="submit" class="bg-blue-600 text-white dark:bg-yellow-500 dark:text-black px-6 py-2 rounded-full hover:scale-105 hover:shadow-lg transition">
                Simpan Booking
            </button>
        </div>
    </form>
</div>

<script>
    const guestOption = document.getElementById('guest_option');
    const oldGuestSection = document.getElementById('old_guest_section');
    const newGuestSection = document.getElementById('new_guest_section');
    const roomSelect = document.getElementById('room_id');
    const hargaPerMalam = document.getElementById('harga_permalam');
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const totalPrice = document.getElementById('total_price');

    guestOption.addEventListener('change', () => {
        oldGuestSection.classList.add('hidden');
        newGuestSection.classList.add('hidden');
        if (guestOption.value === 'old') oldGuestSection.classList.remove('hidden');
        if (guestOption.value === 'new') newGuestSection.classList.remove('hidden');
    });

    roomSelect.addEventListener('change', updateHarga);
    checkIn.addEventListener('change', hitungTotal);
    checkOut.addEventListener('change', hitungTotal);

    function updateHarga() {
        const selected = roomSelect.options[roomSelect.selectedIndex];
        const price = selected.dataset.price || 0;
        hargaPerMalam.value = 'Rp ' + parseInt(price).toLocaleString('id-ID');
        hitungTotal();
    }

    function hitungTotal() {
        const inDate = new Date(checkIn.value);
        const outDate = new Date(checkOut.value);
        const days = (outDate - inDate) / (1000 * 3600 * 24);
        const pricePerNight = roomSelect.options[roomSelect.selectedIndex]?.dataset.price || 0;
        totalPrice.value = (days > 0 && pricePerNight > 0) 
            ? 'Rp ' + (days * pricePerNight).toLocaleString('id-ID') 
            : '';
    }
</script>
@endsection
