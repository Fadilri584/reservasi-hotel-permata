@extends('frontend.layouts.app')

@section('title', 'Kontak Kami - Hotel Permata')

@section('content')
<section class="bg-gray-50 py-20 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-aos="fade-down">
            <h1 class="text-4xl lg:text-5xl font-extrabold text-blue-600">
                Hubungi Kami
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi kami melalui formulir di bawah atau kontak langsung.
            </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-10">
            
            {{-- Kolom Kiri: Form Kontak --}}
            <div class="lg:w-7/12 bg-white border border-gray-200 shadow-xl rounded-2xl p-8" data-aos="fade-right">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('frontend.kontak.kirim') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="nama" class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" required
                               class="w-full border border-gray-300 bg-white text-gray-800 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" id="email" name="email" required
                               class="w-full border border-gray-300 bg-white text-gray-800 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="contoh@email.com" value="{{ old('email') }}">
                    </div>
                    <div>
                        <label for="subjek" class="block text-gray-700 font-semibold mb-2">Subjek</label>
                        <input type="text" id="subjek" name="subjek" required
                               class="w-full border border-gray-300 bg-white text-gray-800 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                               placeholder="Judul pesan Anda" value="{{ old('subjek') }}">
                    </div>
                    <div>
                        <label for="pesan" class="block text-gray-700 font-semibold mb-2">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" required
                                  class="w-full border border-gray-300 bg-white text-gray-800 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                  placeholder="Tulis pesan Anda di sini...">{{ old('pesan') }}</textarea>
                    </div>
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-1">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- Kolom Kanan: Info & Peta --}}
            <div class="lg:w-5/12 space-y-8" data-aos="fade-left">
                {{-- Info Kontak Langsung --}}
                <div class="bg-white border border-gray-200 shadow-xl rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>
                    <div class="space-y-5 text-gray-600">
                        <div class="flex items-start gap-4">
                            <i data-lucide="map-pin" class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0"></i>
                            <div>
                                <h3 class="font-semibold text-gray-800">Alamat</h3>
                                <p>Jl. Jendral Sudirman No.12, Bangko, Jambi</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i data-lucide="phone" class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0"></i>
                            <div>
                                <h3 class="font-semibold text-gray-800">Telepon</h3>
                                <p>(0746) 123456</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i data-lucide="mail" class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0"></i>
                            <div>
                                <h3 class="font-semibold text-gray-800">Email</h3>
                                <p>info@hotelpermata.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Google Maps --}}
<div class="rounded-2xl overflow-hidden border border-gray-200 shadow-xl">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d957.8694178979546!2d102.27528506232579!3d-2.064403198288989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e2e6d6b733cd6f7%3A0x718618d5a77ce732!2sHotel%20Permata!5e1!3m2!1sid!2sid!4v1756925818150!5m2!1sid!2sid" 
        width="100%" 
        height="350" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

            </div>
        </div>
    </div>
</section>

{{-- Pastikan skrip untuk ikon Lucide ada --}}
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
@endsection