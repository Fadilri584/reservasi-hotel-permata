<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Permata - Profesional & Elegan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }

        /* Header & Footer background */
        header, footer {
            position: relative;
            background-image: url("/images/background.jpg");
            background-size: cover;
            background-position: center;
            color: white; /* teks default putih */
        }

        /* Overlay transparan biar teks terbaca */
        header::before, footer::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5); /* hitam transparan */
            z-index: 0;
        }

        /* Pastikan isi header/footer di atas overlay */
        header > *, footer > * {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- HEADER -->
    <header class="sticky top-0 z-50 shadow-md border-b border-gray-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-white hover:text-blue-300 transition">
                Hotel Permata
            </a>

            <button id="menu-toggle" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <nav id="nav-menu" 
                 class="hidden md:flex md:items-center md:space-x-8 
                        md:static absolute top-16 left-0 w-full md:w-auto 
                        bg-black/70 md:bg-transparent px-4 md:px-0 py-4 md:py-0 
                        shadow-md md:shadow-none space-y-2 md:space-y-0 border-t border-gray-700 md:border-none">

                <a href="{{ route('frontend.home') }}" class="block py-2 md:py-0 text-white font-medium hover:text-blue-300 transition">Beranda</a>
                <a href="{{ route('frontend.kamar') }}" class="block py-2 md:py-0 text-white font-medium hover:text-blue-300 transition">Kamar</a>
                <a href="{{ route('frontend.fasilitas') }}" class="block py-2 md:py-0 text-white font-medium hover:text-blue-300 transition">Fasilitas</a>
                <a href="{{ route('frontend.kontak') }}" class="block py-2 md:py-0 text-white font-medium hover:text-blue-300 transition">Kontak</a>
                <a href="{{ route('frontend.booking') }}" class="block py-2 md:py-0 text-white font-medium hover:text-blue-300 transition">Booking</a>
                <a href="{{ route('frontend.galeri') }}" class="block py-2 md:py-0 text-white font-medium hover:text-blue-300 transition">Galeri</a>

                <a href="{{ route('login') }}" class="block md:hidden mt-3 bg-blue-600 text-white font-semibold py-2 px-5 rounded-full text-center transition duration-300 ease-in-out hover:bg-blue-700">
                    Login
                </a>
            </nav>

            <a href="{{ route('login') }}" class="hidden md:inline-block bg-blue-600 text-white font-semibold py-2 px-5 rounded-full transition duration-300 ease-in-out hover:bg-blue-700 hover:shadow-lg hover:-translate-y-0.5">
                Login
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Tentang Hotel -->
            <div>
                <h3 class="font-bold text-lg mb-3 text-white">Hotel Permata</h3>
                <p class="text-gray-200 leading-relaxed">Pengalaman menginap terbaik di jantung kota Bangko. Nikmati kenyamanan dan layanan terbaik kami.</p>
            </div>
            
            <!-- Kontak -->
            <div>
                <h3 class="font-bold text-lg mb-3 text-white">Kontak</h3>
                <ul class="space-y-2 text-gray-200">
                    <li class="flex items-start">
                        <span class="mr-2 mt-1">📍</span>
                        <span>Jl. Jendral Sudirman No.12, Bangko, Jambi</span>
                    </li>
                    <li class="flex items-center">
                        <span class="mr-2">📞</span>
                        <span>(0746) 123456</span>
                    </li>
                     <li class="flex items-center">
                        <span class="mr-2">📧</span>
                        <span>info@hotelpermata.com</span>
                    </li>
                </ul>
            </div>

            <!-- Navigasi -->
            <div>
                <h3 class="font-bold text-lg mb-3 text-white">Navigasi</h3>
                <ul class="space-y-1 text-gray-200">
                    <li><a href="{{ route('frontend.home') }}" class="hover:underline hover:text-blue-300 transition">Beranda</a></li>
                    <li><a href="{{ route('frontend.kamar') }}" class="hover:underline hover:text-blue-300 transition">Kamar</a></li>
                    <li><a href="{{ route('frontend.fasilitas') }}" class="hover:underline hover:text-blue-300 transition">Fasilitas</a></li>
                    <li><a href="{{ route('frontend.kontak') }}" class="hover:underline hover:text-blue-300 transition">Kontak</a></li>
                    <li><a href="{{ route('frontend.booking') }}" class="hover:underline hover:text-blue-300 transition">Booking</a></li>
                    <li><a href="{{ route('frontend.galeri') }}" class="hover:underline hover:text-blue-300 transition">Galeri</a></li>
                </ul>
            </div>
        </div>

        <div class="text-center py-4 bg-black/60 text-gray-300 text-sm border-t border-gray-600">
            &copy; {{ date('Y') }} Hotel Permata. All rights reserved.
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, offset: 50 });

        const menuToggle = document.getElementById('menu-toggle');
        const navMenu = document.getElementById('nav-menu');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                navMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>
