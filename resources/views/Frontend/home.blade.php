@extends('Frontend.layouts.app')

@section('content')
@php
    use App\Models\HeroImage;
    $heroImages = HeroImage::orderBy('id', 'desc')->get();
@endphp

<style>
    /* Mengubah warna pagination swiper menjadi biru */
    .swiper-pagination-bullet {
        background: rgba(59, 130, 246, 0.6); /* blue-600 dengan opacity */
        opacity: 1;
    }
    .swiper-pagination-bullet-active {
        background: #3B82F6; /* blue-600 */
    }
    
    /* Ukuran Swiper untuk kartu kamar */
    .swiper.roomSwiper {
        width: 100%;
        aspect-ratio: 4 / 3;
    }
    .swiper-slide {
        width: 100% !important;
        height: 100%;
    }
</style>

{{-- Hero Section --}}
<section class="bg-gray-50 pt-8 pb-12">
    <div class="w-[95%] mx-auto relative rounded-xl overflow-hidden shadow-2xl" data-aos="fade-in">
        <div class="swiper mySwiper w-full h-[550px] rounded-xl">
            <div class="swiper-wrapper">
                @forelse($heroImages as $img)
                    <div class="swiper-slide relative">
                        <img src="{{ asset('storage/' . $img->path) }}"
                             alt="{{ $img->title ?? 'Gambar Hotel' }}"
                             class="w-full h-full object-cover">
                        
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-center px-6">
                            <h1 class="text-4xl md:text-7xl font-extrabold text-white mb-4 drop-shadow-lg" data-aos="fade-down" data-aos-delay="200">
                                Selamat Datang di <span class="text-blue-400">Hotel Permata</span>
                            </h1>
                            <p class="text-lg md:text-2xl text-white font-light mb-8 drop-shadow-md" data-aos="fade-up" data-aos-delay="300">
                                Pengalaman menginap yang tak terlupakan di Jantung Kota Bangko.
                            </p>
                            <a href="#booking" class="bg-blue-600 text-white font-semibold py-3 px-8 rounded-full transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-1" data-aos="fade-up" data-aos-delay="400">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide relative bg-gray-700">
                        <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-6">
                             <h1 class="text-4xl md:text-7xl font-extrabold text-white mb-4 drop-shadow-lg">
                                Selamat Datang di <span class="text-blue-400">Hotel Permata</span>
                            </h1>
                            <p class="text-lg md:text-2xl text-white font-light mb-8 drop-shadow-md">
                                Pengalaman menginap yang tak terlupakan di Jantung Kota Bangko.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- Tentang Kami Section --}}
<section class="bg-white py-20" id="tentang">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div data-aos="fade-right">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800">
                Selamat Datang di <span class="text-blue-600">Hotel Permata</span>
            </h2>
            <p class="text-lg text-gray-600 leading-relaxed mb-4">
                Hotel Permata telah berdiri sejak tahun <span class="text-blue-600 font-semibold">2010</span>,
                berkomitmen untuk menyediakan layanan penginapan berkualitas yang memadukan kenyamanan modern
                dengan nuansa hangat khas daerah. Kami berdedikasi untuk memberikan pengalaman terbaik bagi setiap tamu.
            </p>
            <p class="text-lg text-gray-600 leading-relaxed mb-6">
                Mari jelajahi lebih jauh tentang perjalanan dan pencapaian kami.
            </p>
            <a href="{{ route('frontend.kontak') }}" class="inline-block bg-blue-600 text-white font-semibold py-3 px-8 rounded-full transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-1">
                Hubungi Kami
            </a>
        </div>
        <div class="flex justify-center" data-aos="fade-left">
            <img src="{{ url('images/berlian.jpg') }}"
                 alt="Hotel Permata"
                 class="rounded-lg shadow-xl w-full max-w-md h-80 object-cover border-4 border-gray-100 transition-transform duration-500 hover:scale-105">
        </div>
    </div>
</section>

{{-- Pilihan Kamar Section --}}
<section class="relative bg-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800" data-aos="fade-down">
                Pilihan Tipe Kamar Kami
            </h2>
            <p class="mt-3 text-gray-500" data-aos="fade-down" data-aos-delay="100">Temukan kenyamanan yang sempurna untuk Anda.</p>
        </div>

        @if($roomTypes->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($roomTypes as $index => $roomType)
                    <div @class([
                            'bg-white rounded-xl overflow-hidden flex flex-col justify-between hover:-translate-y-2 transition-all duration-300 group',
                            'border-2 border-yellow-400 shadow-xl shadow-yellow-500/20' => $roomType->is_popular,
                            'shadow-lg hover:shadow-2xl' => !$roomType->is_popular,
                         ])
                         data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                        <div class="relative">
                            @if($roomType->photos->isNotEmpty())
                                <div class="swiper roomSwiper">
                                    <div class="swiper-wrapper">
                                        @foreach($roomType->photos as $photo)
                                            <div class="swiper-slide">
                                                <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto Kamar {{ $roomType->name }}" class="w-full h-full object-cover" loading="lazy" />
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-pagination"></div>
                                </div>
                            @else
                                <img src="{{ asset('images/no-image.png') }}" alt="Tidak ada foto" class="w-full aspect-[4/3] object-cover bg-gray-200" />
                            @endif

                            @if($roomType->is_bestseller)
                                <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full z-10 select-none">
                                    🔥 Terlaris
                                </div>
                            @endif

                            @if($roomType->is_popular)
                                <div class="absolute top-4 right-4 bg-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full z-10 select-none">
                                    Paling Populer
                                </div>
                            @endif
                        </div>

                        <div class="p-6 flex-grow flex flex-col">
                           <div class="flex justify-between items-start gap-3">
                               <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $roomType->name }}</h3>
                               <div class="flex items-center space-x-1 flex-shrink-0">
                                   @for($i = 1; $i <= 5; $i++)
                                       <svg class="w-5 h-5 {{ $i <= $roomType->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                   @endfor
                               </div>
                           </div>
                           <p class="mt-2 text-sm text-gray-600 flex-grow">{{ Str::limit($roomType->description, 100) }}</p>
                           <div class="mt-4 pt-4 border-t border-gray-100 flex items-center flex-wrap gap-x-4 gap-y-2 text-sm text-gray-600">
                               @if($roomType->capacity)
                                   <div class="flex items-center gap-1.5" title="Kapasitas Tamu"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg><span class="font-medium">{{ $roomType->capacity }} Tamu</span></div>
                               @endif
                               @if($roomType->includes_breakfast)
                                   <div class="flex items-center gap-1.5" title="Termasuk Sarapan"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M12 22V4a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v18c0 1.1.9 2 2 2h5a2 2 0 0 0 2-2Z"/><path d="M16 12h.01"/><path d="M16 6h.01"/></svg><span class="font-medium">Sarapan</span></div>
                               @endif
                           </div>
                           <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                               <p class="text-gray-800 font-bold text-xl">Rp {{ number_format($roomType->price, 0, ',', '.') }}<span class="text-sm font-normal text-gray-500">/malam</span></p>
                               <a href="{{ route('frontend.kamar') }}" 
                                  @class([
                                       'text-white font-semibold px-5 py-2 rounded-lg transition-all duration-300 text-center text-sm',
                                       'bg-gradient-to-r from-yellow-400 to-amber-500 hover:from-yellow-500 hover:to-amber-600 text-black' => $roomType->is_popular,
                                       'bg-blue-600 hover:bg-blue-700' => !$roomType->is_popular,
                                   ])>
                                   Lihat Kamar
                               </a>
                           </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500 text-lg">Belum ada tipe kamar yang tersedia saat ini.</p>
        @endif
    </div>
</section>

{{-- Fasilitas Unggulan Section --}}
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-down">
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-600">
                Fasilitas Unggulan Kami
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Kami menyediakan berbagai fasilitas modern untuk memastikan kenyamanan Anda selama menginap.
            </p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-gray-50/50 rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=srgb&w=600" alt="Restoran" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-3">
                        <i data-lucide="utensils-crossed" class="w-8 h-8 text-blue-600"></i>
                        <h3 class="text-xl font-semibold text-blue-600">Restoran & Kafe</h3>
                    </div>
                    <p class="text-gray-600">Sajian lezat hidangan lokal dan internasional di restoran kami.</p>
                </div>
            </div>
            <div class="bg-gray-50/50 rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1554415707-6e8cfc93fe23?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=srgb&w=600" alt="Wi-Fi di Lobby Hotel" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-3">
                        <i data-lucide="wifi" class="w-8 h-8 text-blue-600"></i>
                        <h3 class="text-xl font-semibold text-blue-600">Wi-Fi Cepat Gratis</h3>
                    </div>
                    <p class="text-gray-600">Tetap terhubung dengan akses internet berkecepatan tinggi di seluruh area.</p>
                </div>
            </div>
            <div class="bg-gray-50/50 rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="300">
                 <img src="https://images.unsplash.com/photo-1560440021-33f9b867899d?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=srgb&w=600" alt="Layanan Kamar" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-3">
                        <i data-lucide="concierge-bell" class="w-8 h-8 text-blue-600"></i>
                        <h3 class="text-xl font-semibold text-blue-600">Layanan Kamar 24 Jam</h3>
                    </div>
                    <p class="text-gray-600">Kami siap melayani kebutuhan Anda kapan saja, siang maupun malam.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Hubungi Kami Section --}}
<section class="bg-gray-100 py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl md:text-4xl font-bold text-center mb-12 text-blue-600" data-aos="fade-down">
            Hubungi Kami
        </h1>
        
        <div class="bg-white border border-gray-200 shadow-xl rounded-xl p-6 sm:p-10" data-aos="zoom-in">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">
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
                           class="w-full border border-gray-300 bg-white text-gray-800 rounded-md p-3 
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}">
                </div>
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" id="email" name="email" required
                           class="w-full border border-gray-300 bg-white text-gray-800 rounded-md p-3
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="contoh@email.com" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="subjek" class="block text-gray-700 font-semibold mb-2">Subjek</label>
                    <input type="text" id="subjek" name="subjek" required
                           class="w-full border border-gray-300 bg-white text-gray-800 rounded-md p-3
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Judul pesan Anda" value="{{ old('subjek') }}">
                </div>
                <div>
                    <label for="pesan" class="block text-gray-700 font-semibold mb-2">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5" required
                              class="w-full border border-gray-300 bg-white text-gray-800 rounded-md p-3
                                     focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                              placeholder="Tulis pesan Anda di sini...">{{ old('pesan') }}</textarea>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 px-8 rounded-full transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-1">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</section>

{{-- ======================================================= --}}
{{--         ✅ PERUBAHAN ADA DI SECTION DI BAWAH INI           --}}
{{-- ======================================================= --}}
<section class="bg-gray-50 py-16 sm:py-24" id="booking">
    {{-- Atribut data-aos="fade-up" telah dihapus dari div di bawah ini --}}
    <div class="max-w-2xl mx-auto px-6 text-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold mb-4 text-gray-800">
            Siap untuk Menginap?
        </h2>
        <p class="text-base sm:text-lg mb-8 text-gray-600 leading-relaxed">
            Pesan kamar Anda sekarang dan nikmati pengalaman menginap yang nyaman dan tak terlupakan di 
            <span class="font-semibold text-blue-600">Hotel Permata</span>.
        </p>
        <a href="{{ route('frontend.booking') }}" 
           class="inline-block bg-blue-600 text-white font-semibold py-3 px-8 rounded-full 
                  transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-1">
            Pesan Sekarang
        </a>
    </div>
</section>

{{-- Swiper JS CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

{{-- AOS JS CDN --}}
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>

<script>
  // Inisialisasi AOS (Animasi saat scroll)
  AOS.init({
    duration: 800,
    once: true,
  });

  // Inisialisasi semua Swiper (Slider)
  document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi Swiper untuk Hero Section
    new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false
        },
        effect: 'fade',
        fadeEffect: { crossFade: true },
    });

    // Inisialisasi Swiper untuk setiap kartu kamar
    document.querySelectorAll('.roomSwiper').forEach(function(swiperEl) {
        new Swiper(swiperEl, {
            loop: true,
            speed: 800,
            autoplay: {
                delay: Math.floor(Math.random() * 2000) + 3500, // Acak delay
                disableOnInteraction: false
            },
            pagination: {
                el: swiperEl.querySelector('.swiper-pagination'),
                clickable: true
            },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            observer: true,
            observeParents: true,
        });
    });
  });
</script>
@endsection