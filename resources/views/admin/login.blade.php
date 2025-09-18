<!DOCTYPE html>
<html lang="id" class="transition-colors duration-500">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Hotel Permata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        navy: {
                            900: '#0a192f',
                            800: '#112240',
                        },
                        softblue: '#e6f0fa'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-softblue text-gray-900 dark:bg-navy-900 dark:text-gray-100 flex items-center justify-center min-h-screen transition-colors duration-500">

    <div class="w-full max-w-sm bg-white dark:bg-navy-800 p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-yellow-500/30">
        <h2 class="text-2xl font-bold text-center text-blue-600 dark:text-yellow-400 mb-6">🔑 Login Admin</h2>

        {{-- Pesan error validasi --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 px-4 py-2 rounded-lg border border-red-400 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block mb-1 font-medium">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-navy-900 focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-500 focus:outline-none"/>
            </div>

            <div>
                <label for="password" class="block mb-1 font-medium">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-navy-900 focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-500 focus:outline-none"/>
            </div>

            <button type="submit"
                    class="w-full py-2 rounded-lg bg-blue-500 text-white font-bold hover:bg-blue-400 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition">
                Login
            </button>

            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="text-blue-600 dark:text-yellow-400 hover:underline">
                    ⬅ Kembali ke Beranda
                </a>
            </div>
        </form>

        <!-- Tombol toggle dark mode -->
        <div class="text-center mt-6">
            <button id="darkToggle"
                    class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-yellow-500 dark:text-black text-gray-800 hover:bg-gray-300 dark:hover:bg-yellow-400 transition">
                🌙 Dark Mode
            </button>
        </div>
    </div>

    <script>
        const toggle = document.getElementById('darkToggle');
        const html = document.documentElement;

        // cek preferensi user
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
            toggle.textContent = '☀️ Light Mode';
        } else {
            toggle.textContent = '🌙 Dark Mode';
        }

        toggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.theme = 'dark';
                toggle.textContent = '☀️ Light Mode';
            } else {
                localStorage.theme = 'light';
                toggle.textContent = '🌙 Dark Mode';
            }
        });
    </script>
</body>
</html>
