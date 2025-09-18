@extends('Frontend.layouts.app')

@section('content')
<section class="bg-gray-50 py-16 px-4">
    <div class="max-w-3xl mx-auto bg-white border border-gray-200 shadow-xl rounded-2xl p-8" data-aos="fade-up">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-blue-600">Formulir Pemesanan Kamar</h2>
            <p class="mt-2 text-gray-600">Lengkapi detail di bawah untuk mengamankan kamar Anda.</p>
        </div>

        {{-- Pesan Kontekstual --}}
        <div class="mb-6 p-4 bg-blue-50 text-blue-700 rounded-lg text-center">
            <p>Pesan sekarang untuk mengamankan kamar Anda di akhir pekan panjang ini!</p>
        </div>

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 text-red-700 font-semibold text-center rounded-lg">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 font-semibold text-center rounded-lg">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('frontend.storeBooking') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- 1. Informasi Tamu --}}
            <fieldset class="space-y-5">
                <legend class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-4 w-full">1. Informasi Tamu</legend>
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                    </div>
                    <div>
                        <label for="nomor_hp" class="block text-sm font-semibold text-gray-700 mb-1">No. HP</label>
                        <input type="text" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                    </div>
                </div>
                <div>
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('alamat') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Upload Identitas (KTP/SIM)</label>
                    <label for="foto_identitas" class="custom-file-upload">
                        <span class="file-name">Pilih file...</span>
                        <span>Browse</span>
                    </label>
                    <input type="file" id="foto_identitas" name="foto_identitas" class="hidden-file-input" required />
                </div>
            </fieldset>

            {{-- 2. Detail Reservasi --}}
            <fieldset class="space-y-5">
                <legend class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-4 w-full">2. Detail Reservasi</legend>
                <div>
                    <label for="room_type_id" class="block text-sm font-semibold text-gray-700 mb-1">Pilih Tipe Kamar</label>
                    <select name="room_type_id" id="room_type_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Tipe Kamar --</option>
                        @foreach ($roomTypes as $type)
                            <option value="{{ $type->id }}" data-price="{{ $type->price }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga per Malam</label>
                    <input type="text" id="harga_permalam" class="w-full border-gray-300 bg-gray-100 text-gray-700 font-medium rounded-lg px-4 py-2" readonly>
                </div>
                <div class="flex flex-col sm:flex-row gap-5">
                    <div class="flex-1">
                        <label for="check_in" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Check-in</label>
                        <input type="date" name="check_in" id="check_in" value="{{ old('check_in') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="flex-1">
                        <label for="check_out" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Check-out</label>
                        <input type="date" name="check_out" id="check_out" value="{{ old('check_out') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Total Harga</label>
                    <input type="text" name="total_price" id="total_price" class="w-full border-gray-300 bg-gray-100 text-gray-700 font-bold rounded-lg px-4 py-2" readonly>
                </div>
            </fieldset>

            {{-- 3. Pembayaran --}}
            <fieldset class="space-y-5">
                <legend class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-4 w-full">3. Pembayaran</legend>
                <div>
                    <label for="payment_detail_id" class="block text-sm font-semibold text-gray-700 mb-1">Metode Pembayaran</label>
                    <select name="payment_detail_id" id="payment_detail_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        @php
                            $grouped = $paymentDetail->groupBy(fn($item) => $item->method->name);
                        @endphp
                        @foreach ($grouped as $methodName => $details)
                            <optgroup label="{{ $methodName }}">
                                @foreach ($details as $detail)
                                    <option value="{{ $detail->id }}" {{ old('payment_detail_id') == $detail->id ? 'selected' : '' }}>
                                        {{ $detail->provider_name }} ({{ $detail->account_number }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Upload Bukti Pembayaran</label>
                    <label for="payment_proof" class="custom-file-upload">
                        <span class="file-name">Pilih file...</span>
                        <span>Browse</span>
                    </label>
                    <input type="file" id="payment_proof" name="payment_proof" class="hidden-file-input" required>
                </div>
            </fieldset>
            
            <div class="text-center pt-4">
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-1">
                    Konfirmasi & Pesan Kamar
                </button>
            </div>
        </form>
    </div>
</section>

<style>
    /* Styling untuk input file kustom */
    .custom-file-upload {
        border: 1px solid #d1d5db; /* border-gray-300 */
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem; /* rounded-lg */
        cursor: pointer;
        background-color: white;
    }
    .custom-file-upload .file-name {
        color: #6b7280; /* text-gray-500 */
        font-size: 0.875rem;
    }
    .custom-file-upload span:last-child {
        background-color: #f3f4f6; /* bg-gray-100 */
        padding: 0.25rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151; /* text-gray-700 */
    }
    .hidden-file-input {
        display: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Logika untuk Input File Kustom ---
    document.querySelectorAll('.hidden-file-input').forEach(input => {
        const correspondingLabel = document.querySelector(`label[for="${input.id}"]`);
        const fileNameSpan = correspondingLabel.querySelector('.file-name');

        input.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                fileNameSpan.textContent = e.target.files[0].name;
                fileNameSpan.style.color = '#1f2937'; // text-gray-800
            } else {
                fileNameSpan.textContent = 'Pilih file...';
                fileNameSpan.style.color = '#6b7280'; // text-gray-500
            }
        });
    });

    // --- Logika untuk Harga dan Total Harga ---
    const roomSelect = document.getElementById('room_type_id');
    const hargaPerMalam = document.getElementById('harga_permalam');
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const totalPrice = document.getElementById('total_price');

    // Mencegah memilih tanggal di masa lalu
    const today = new Date().toISOString().split('T')[0];
    checkIn.setAttribute('min', today);
    checkOut.setAttribute('min', today);
    
    checkIn.addEventListener('change', () => {
        if(checkIn.value) {
            checkOut.setAttribute('min', checkIn.value);
        }
    });

    const updateHarga = () => {
        const selected = roomSelect.options[roomSelect.selectedIndex];
        const price = selected.dataset.price || 0;
        hargaPerMalam.value = price ? 'Rp ' + parseInt(price).toLocaleString('id-ID') : '';
        hitungTotal();
    };

    const hitungTotal = () => {
        const inDate = new Date(checkIn.value);
        const outDate = new Date(checkOut.value);
        const timeDiff = outDate.getTime() - inDate.getTime();
        const days = Math.ceil(timeDiff / (1000 * 3600 * 24));
        const pricePerNight = roomSelect.options[roomSelect.selectedIndex]?.dataset.price || 0;

        if (days > 0 && pricePerNight > 0) {
            totalPrice.value = 'Rp ' + (days * pricePerNight).toLocaleString('id-ID');
        } else {
            totalPrice.value = '';
        }
    };

    roomSelect.addEventListener('change', updateHarga);
    checkIn.addEventListener('change', hitungTotal);
    checkOut.addEventListener('change', hitungTotal);

    // Inisialisasi saat halaman dimuat
    updateHarga();
});
</script>
@endsection