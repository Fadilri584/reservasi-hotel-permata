@extends('Frontend.layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<link href="https://cdn.jsdelivr.net/npm/simplelightbox@2.14.1/dist/simple-lightbox.min.css" rel="stylesheet">

<style>
    .swiper.roomSwiper { width: 100%; aspect-ratio: 16 / 10; }
    .swiper-slide { width: 100% !important; height: 100%; cursor: pointer; }
    .swiper-pagination-bullet { background: rgba(59, 130, 246, 0.6); opacity: 1; }
    .swiper-pagination-bullet-active { background: #3B82F6; }
</style>

<section class="relative bg-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-extrabold text-center mb-4 text-gray-800" data-aos="fade-down">
            Pilihan Tipe Kamar Kami
        </h2>
        <p class="text-center text-gray-500 mb-14" data-aos="fade-down" data-aos-delay="100">Temukan kenyamanan yang sempurna untuk Anda.</p>

        @if($roomTypes->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($roomTypes as $index => $roomType)
                    <div @class([
                            'bg-white rounded-xl overflow-hidden flex flex-col justify-between hover:-translate-y-2 transition-all duration-300 group',
                            'border-2 border-yellow-400 shadow-xl shadow-yellow-500/20' => $roomType->is_popular,
                            'shadow-lg hover:shadow-2xl' => !$roomType->is_popular,
                         ])
                         data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

                        <div class="relative">
                            @if($roomType->photos->isNotEmpty())
                                <div class="swiper roomSwiper" id="swiper-{{ $index }}">
                                    <div class="swiper-wrapper roomGallery">
                                        @foreach($roomType->photos as $photo)
                                            <div class="swiper-slide">
                                                <a href="{{ asset('storage/' . $photo->photo_path) }}" data-lightbox="room-{{ $index }}">
                                                    <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto Kamar {{ $roomType->name }}" class="w-full h-full object-cover" />
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-pagination"></div>
                                </div>
                            @else
                                <img src="{{ asset('images/no-image.png') }}" alt="Tidak ada foto" class="w-full aspect-[16/10] object-cover bg-gray-100" />
                            @endif

                            @if($roomType->is_bestseller)
                                <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full z-10">
                                    🔥 Terlaris
                                </div>
                            @endif

                            @if($roomType->is_popular)
                                <div class="absolute top-4 right-4 bg-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full z-10">
                                    Paling Populer
                                </div>
                            @endif
                        </div>

                        {{-- Info Kamar --}}
                        <div class="p-6 flex-grow flex flex-col">
                           <div class="flex justify-between items-start">
                               <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $roomType->name }}</h3>
                               <div class="flex items-center space-x-1">
                                   @for($i = 1; $i <= 5; $i++)
                                       <svg class="w-5 h-5 {{ $i <= $roomType->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                   @endfor
                               </div>
                           </div>
                           <p class="mt-2 text-sm text-gray-600 flex-grow">{{ Str::limit($roomType->description, 100) }}</p>
                           <div class="mt-4 pt-4 border-t border-gray-100 flex items-center flex-wrap gap-x-4 gap-y-2 text-sm text-gray-600">
                               @if($roomType->capacity)
                                   <div class="flex items-center" title="Kapasitas Tamu"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg><span class="font-medium">{{ $roomType->capacity }} Tamu</span></div>
                               @endif
                               @if($roomType->includes_breakfast)
                                   <div class="flex items-center" title="Termasuk Sarapan"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M9 18h6"></path><path d="M7 6c0-2.21 1.79-4 4-4h2c2.21 0 4 1.79 4 4v14H7V6z"></path></svg><span class="font-medium">Sarapan</span></div>
                               @endif
                               @foreach($roomType->facilities as $facility)
                                   <div class="flex items-center" title="{{ $facility->name }}">{!! $facility->icon_svg !!}<span class="font-medium">{{ $facility->name }}</span></div>
                               @endforeach
                           </div>
                           <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                               <p class="text-gray-800 font-bold text-xl">Rp {{ number_format($roomType->price, 0, ',', '.') }}<span class="text-sm font-normal text-gray-500">/ malam</span></p>
                               <a href="{{ route('frontend.booking') }}" 
                                   @class([
                                       'text-white font-semibold px-5 py-2 rounded-lg transition-all duration-300',
                                       'bg-gradient-to-r from-yellow-400 to-amber-500 hover:from-yellow-500 hover:to-amber-600 text-black' => $roomType->is_popular,
                                       'bg-blue-600 hover:bg-blue-700' => !$roomType->is_popular,
                                   ])>
                                   Booking Sekarang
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

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simplelightbox@2.14.1/dist/simple-lightbox.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Swiper
    document.querySelectorAll('.roomSwiper').forEach(function(swiperEl) {
        new Swiper(swiperEl, {
            loop: true,
            speed: 800,
            autoplay: { delay: 4500, disableOnInteraction: false },
            pagination: { el: swiperEl.querySelector('.swiper-pagination'), clickable: true },
            effect: 'fade', fadeEffect: { crossFade: true },
            observer: true, observeParents: true,
        });
    });

    // Lightbox
    document.querySelectorAll('.roomSwiper').forEach(function(swiperEl, idx) {
        const lightbox = new SimpleLightbox(swiperEl.querySelectorAll('a'), {
            captions: true,
            captionsData: 'alt',
            animationSlide: true,
        });
    });

});
</script>

@endsection
