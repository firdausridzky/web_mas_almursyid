<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — MAS Al Mursyid</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-emerald-950 text-white hidden md:flex flex-col">
        <div class="p-6 text-lg font-bold border-b border-emerald-900">
            Admin MAS Al Mursyid
        </div>
        <nav class="flex-1 p-4 space-y-2 text-sm">
            <a href="/admin/dashboard" class="block px-4 py-2.5 rounded-lg bg-emerald-800 font-semibold">Dashboard</a>
            <a href="#" class="block px-4 py-2.5 rounded-lg hover:bg-emerald-900">Kelola Berita</a>
            <a href="#" class="block px-4 py-2.5 rounded-lg hover:bg-emerald-900">Data Guru</a>
            <a href="/" class="block px-4 py-2.5 rounded-lg hover:bg-emerald-900 text-emerald-300">Lihat Website</a>
        </nav>
        <div class="p-4 border-t border-emerald-900">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 rounded-lg bg-red-600/80 hover:bg-red-600 text-sm font-semibold">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Dashboard --}}
    <main class="flex-1 p-6 md:p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Pengelola</h1>
            <a href="/admin/berita/form" class="bg-emerald-800 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-emerald-900">
                + Tambah Berita
            </a>
        </div>

        {{-- Kartu Ringkasan --}}
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Total Berita</p>
                <p class="text-3xl font-bold text-emerald-900 mt-1">12</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Total Guru & Staf</p>
                <p class="text-3xl font-bold text-emerald-900 mt-1">24</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Ekstrakurikuler</p>
                <p class="text-3xl font-bold text-emerald-900 mt-1">8</p>
            </div>
        </div>

        {{-- Tabel Data Berita --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200 font-bold text-slate-900">
                Daftar Berita Terbaru
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">No</th>
                        <th class="px-5 py-3">Judul Berita</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @for ($i = 1; $i <= 3; $i++)
                        <tr>
                            <td class="px-5 py-3">{{ $i }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900">Judul Berita Sekolah {{ $i }}</td>
                            <td class="px-5 py-3 text-slate-500">30 Nov 2026</td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="/" class="text-amber-600 font-semibold hover:underline">Edit</a>
                                <button type="button" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>