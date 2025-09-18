<!DOCTYPE html>
<html lang="en" 
      x-data="{ 
          sidebarOpen: false, 
          darkMode: localStorage.getItem('theme') === 'dark' 
      }" 
      x-init="
        if(darkMode){ document.documentElement.classList.add('dark') } 
        $watch('darkMode', val => { 
            localStorage.setItem('theme', val ? 'dark' : 'light'); 
            document.documentElement.classList.toggle('dark', val); 
        })
      ">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Hotel Permata</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class'
      }
    </script>

    <!-- Alpine -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        html { scroll-behavior: smooth; font-family: 'Poppins', sans-serif; }
        .blue-grid {
            background-image: linear-gradient(90deg, rgba(59,130,246,0.05) 1px, transparent 1px),
                              linear-gradient(rgba(59,130,246,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="bg-white text-slate-800 dark:bg-[#0a1a33] dark:text-gray-100 transition-colors duration-300 blue-grid">

<!-- Sidebar -->
<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-80 md:translate-x-0'" 
     class="fixed inset-y-0 left-0 w-80 transition-transform duration-300 
            bg-blue-500 dark:bg-blue-900 p-5 rounded-r-3xl overflow-y-auto z-50 shadow-lg text-white">

    <!-- Logo + Close -->
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold">Hotel Permata</h2>
        <button @click="sidebarOpen = false" class="md:hidden text-white text-lg">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Admin Info -->
    <div class="flex items-center p-3 mb-8 bg-white bg-opacity-20 dark:bg-opacity-10 rounded-xl">
        <div class="w-10 h-10 flex items-center justify-center bg-white text-blue-600 rounded-full">
            <i class="fas fa-user"></i>
        </div>
        <div class="ml-3">
            @php $admin = Auth::guard('admin')->user(); @endphp
            <p class="text-sm font-semibold">{{ $admin->name }}</p>
            <p class="text-xs text-gray-200">{{ $admin->email }}</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-white text-blue-600 font-semibold' : 'hover:bg-blue-600' }}">
            <i class="fas fa-tachometer-alt w-5"></i> <span class="ml-3">Dashboard</span>
        </a>
        <a href="{{ route('bookings.index') }}" class="flex items-center p-3 rounded-xl transition {{ request()->routeIs('bookings.*') ? 'bg-white text-blue-600 font-semibold' : 'hover:bg-blue-600' }}">
            <i class="fas fa-calendar w-5"></i> <span class="ml-3">Reservasi</span>
        </a>
        <a href="{{ route('rooms.index') }}" class="flex items-center p-3 rounded-xl transition {{ request()->routeIs('rooms.*') ? 'bg-white text-blue-600 font-semibold' : 'hover:bg-blue-600' }}">
            <i class="fas fa-bed w-5"></i> <span class="ml-3">Kamar</span>
        </a>
        <a href="{{ route('guests.index') }}" class="flex items-center p-3 rounded-xl transition {{ request()->routeIs('guests.*') ? 'bg-white text-blue-600 font-semibold' : 'hover:bg-blue-600' }}">
            <i class="fas fa-users w-5"></i> <span class="ml-3">Tamu</span>
        </a>
        <a href="{{ route('facilities.index') }}" class="flex items-center p-3 rounded-xl transition {{ request()->routeIs('facilities.*') ? 'bg-white text-blue-600 font-semibold' : 'hover:bg-blue-600' }}">
            <i class="fas fa-concierge-bell w-5"></i> <span class="ml-3">Fasilitas</span>
        </a>
        <a href="{{ route('payment-methods.index') }}" class="flex items-center p-3 rounded-xl transition {{ request()->routeIs('payment-methods.*') ? 'bg-white text-blue-600 font-semibold' : 'hover:bg-blue-600' }}">
            <i class="fas fa-money-bill-wave w-5"></i> <span class="ml-3">Keuangan</span>
        </a>

        <!-- Pengaturan -->
        <div x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex items-center justify-between p-3 rounded-xl hover:bg-blue-600 transition">
                <div class="flex items-center">
                    <i class="fas fa-cog w-5"></i>
                    <span class="ml-3">Pengaturan</span>
                </div>
                <i :class="open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
            </button>
            <div x-show="open" x-transition class="ml-8 mt-2 space-y-2 text-sm">
                <a href="{{ route('admin.register.form') }}" class="block px-2 py-1 rounded hover:bg-blue-600">Registrasi Admin</a>
                <a href="{{ route('admin.hero_images.index') }}" class="block px-2 py-1 rounded hover:bg-blue-600">Background Web</a>
                <a href="{{ route('galleries.index') }}" class="block px-2 py-1 rounded hover:bg-blue-600">Galeri</a>
                <a href="{{ route('admins.index') }}" class="block px-2 py-1 rounded hover:bg-blue-600">Info akun</a>
            </div>
        </div>
    </nav>

    <!-- Logout -->
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-10">
        @csrf
        <button type="submit" class="w-full flex items-center p-3 rounded-xl bg-white bg-opacity-20 hover:bg-blue-600 transition">
            <i class="fas fa-sign-out-alt w-5"></i> <span class="ml-3">Keluar</span>
        </button>
    </form>
</div>

<!-- Topbar (Mobile) -->
<div class="md:hidden flex items-center justify-between bg-blue-500 dark:bg-blue-900 p-4 shadow-lg text-white sticky top-0 z-50">
    <button @click="sidebarOpen = true" class="text-xl"><i class="fas fa-bars"></i></button>
    <h1 class="text-lg font-bold">Hotel Permata</h1>
    <!-- Toggle dark mode -->
    <button @click="darkMode = !darkMode" class="ml-4">
        <span x-show="!darkMode">🌙</span>
        <span x-show="darkMode">☀️</span>
    </button>
</div>

<!-- Topbar (Desktop) -->
<div class="hidden md:flex items-center justify-between 
            bg-white dark:bg-[#0a1a33] 
            px-6 py-4 shadow-md ml-80 
            fixed top-0 right-0 z-40 
            w-[calc(100%-20rem)]">
    <h1 class="text-lg font-bold text-blue-600 dark:text-blue-300">Admin Panel</h1>
    <button @click="darkMode = !darkMode" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700">
        <span x-show="!darkMode">🌙</span>
        <span x-show="darkMode">☀️</span>
    </button>
</div>

<!-- Main Content -->
<main class="flex-1 md:ml-80 min-h-screen p-6 pt-24">
    @yield('content')
</main>

</body>
</html>
