<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MAS Al Mursyid')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    {{-- Navbar --}}
    <header class="bg-emerald-900 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-xl font-bold tracking-wide">
                MAS Al Mursyid
            </a>

            {{-- Menu Desktop --}}
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="/" class="hover:text-emerald-200 transition">Beranda</a>
                <a href="/profil" class="hover:text-emerald-200 transition">Profil</a>
                <a href="/berita" class="hover:text-emerald-200 transition">Berita</a>
                <a href="/login" class="bg-white text-emerald-900 px-4 py-2 rounded-lg font-semibold hover:bg-emerald-100 transition">
                    Login
                </a>
            </nav>

            {{-- Tombol Menu Mobile --}}
            <button id="menu-btn" class="md:hidden p-2 rounded hover:bg-emerald-800">
                ☰
            </button>
        </div>

        {{-- Menu Mobile --}}
        <div id="mobile-menu" class="hidden md:hidden bg-emerald-800 px-4 pb-4 space-y-2 text-sm">
            <a href="/" class="block py-2 border-b border-emerald-700">Beranda</a>
            <a href="/profil" class="block py-2 border-b border-emerald-700">Profil</a>
            <a href="/berita" class="block py-2 border-b border-emerald-700">Berita</a>
            <a href="/login" class="block py-2 font-semibold text-emerald-200">Login</a>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-300 text-sm py-8 mt-12">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="font-semibold text-white">MAS Al Mursyid</p>
            <p>&copy; {{ date('Y') }} Website Resmi MAS Al Mursyid. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.getElementById('menu-btn').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>