@extends('Frontend.layouts.app')

@section('content')
{{-- 1. Menambahkan CSS Fancybox dari CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-down">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-blue-600">
                📸 Galeri Foto
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Lihat momen dan sudut terbaik dari Hotel Permata melalui koleksi foto kami.
            </p>
        </div>

        @if($galleries->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($galleries as $gallery)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl relative" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        
                        {{-- Badge untuk item baru --}}
                        @if($loop->first)
                        <span class="absolute top-3 right-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full z-10">Baru</span>
                        @endif

                        {{-- 2. Wrapper gambar diubah untuk menggunakan Fancybox --}}
                        <a href="{{ asset('uploads/gallery/'.$gallery->image) }}" 
                           data-fancybox="gallery" 
                           data-caption="{{ $gallery->title }} <br> <small>{{ $gallery->description }}</small>"
                           class="block overflow-hidden cursor-pointer">
                            <img src="{{ asset('uploads/gallery/'.$gallery->image) }}" class="w-full h-60 object-cover transition-transform duration-500 ease-in-out hover:scale-110" alt="{{ $gallery->title }}">
                        </a>

                        <div class="p-6">
                            <h3 class="font-bold text-lg text-blue-600 truncate">{{ $gallery->title }}</h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mt-2">{{ $gallery->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500 text-lg">Galeri masih kosong. Foto-foto akan segera ditambahkan.</p>
        @endif
    </div>
</section>

{{-- 3. Kode HTML untuk lightbox lama sudah tidak diperlukan lagi dan dihapus --}}

{{-- 4. Menambahkan JavaScript Fancybox dari CDN dan mengaktifkannya --}}
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Cukup satu baris ini untuk mengaktifkan galeri Fancybox
    Fancybox.bind('[data-fancybox="gallery"]', {
        // Opsi tambahan bisa diletakkan di sini
        Thumbs: false, // Menyembunyikan thumbnail di samping
        Toolbar: {
            display: {
                left: ["infobar"],
                middle: [],
                right: ["close"],
            },
        },
    });
});
</script>
@endsection