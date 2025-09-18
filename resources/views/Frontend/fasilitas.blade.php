@extends('Frontend.layouts.app')

@section('content')
<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-down">
            <h2 class="text-4xl font-extrabold text-blue-600">
                Fasilitas Unggulan Kami
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Kami menyediakan berbagai fasilitas modern untuk memastikan kenyamanan Anda selama menginap.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
       
        

            {{-- Kartu Fasilitas: Restoran & Kafe --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ url('images/bar.jpg') }}" alt="Restoran" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-3">
                        <i data-lucide="utensils-crossed" class="w-8 h-8 text-blue-600"></i>
                        <h3 class="text-xl font-semibold text-blue-600">Restoran & Kafe</h3>
                    </div>
                    <p class="text-gray-600">Sajian lezat hidangan lokal  di Kafe kami.</p>
                </div>
            </div>

            {{-- Kartu Fasilitas: Wi-Fi Gratis --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="300">
                <img src="https://images.unsplash.com/photo-1554415707-6e8cfc93fe23?ixlib=rb-4.0.3&q=85&fm=jpg&crop=entropy&cs=srgb&w=600" alt="Wi-Fi di Lobby Hotel" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-3">
                        <i data-lucide="wifi" class="w-8 h-8 text-blue-600"></i>
                        <h3 class="text-xl font-semibold text-blue-600">Wi-Fi Cepat Gratis</h3>
                    </div>
                    <p class="text-gray-600">Tetap terhubung dengan akses internet berkecepatan tinggi di seluruh area.</p>
                </div>
            </div>

            {{-- Kartu Fasilitas: Parkir Luas --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="400">
                <img src="{{ url('images/parkir.jpg') }}" alt="Area Parkir Hotel" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-3">
                        <i data-lucide="car" class="w-8 h-8 text-blue-600"></i>
                        <h3 class="text-xl font-semibold text-blue-600">Parkir Luas & Aman</h3>
                    </div>
                    <p class="text-gray-600">Area parkir yang luas dan aman tersedia gratis untuk semua tamu.</p>
                </div>
            </div>

            

            {{-- Kartu Fasilitas: Layanan Kamar 24 Jam --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 hover:shadow-xl" data-aos="fade-up" data-aos-delay="600">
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

{{-- Pastikan skrip ini ada di layout utama Anda atau di bawah sini --}}
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-in-out',
    });
</script>
@endsection