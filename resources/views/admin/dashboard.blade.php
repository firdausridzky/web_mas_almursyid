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
            <a href="/berita" class="block px-4 py-2.5 rounded-lg hover:bg-emerald-900">Kelola Berita</a>
            <a href="/profil" class="block px-4 py-2.5 rounded-lg hover:bg-emerald-900">Profil Sekolah</a>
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
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Pengelola</h1>
                <p class="text-sm text-slate-500 mt-0.5">Login sebagai: {{ auth()->user()->name ?? 'Admin' }} ({{ auth()->user()->role ?? 'admin' }})</p>
            </div>
            <a href="/admin/berita/form" class="bg-emerald-800 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-emerald-900">
                + Tambah Berita
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- Kartu Ringkasan --}}
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">Total Berita</p>
                <p class="text-3xl font-bold text-emerald-900 mt-1">{{ $beritas->count() }}</p>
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
                    @forelse ($beritas as $index => $berita)
                        <tr>
                            <td class="px-5 py-3">{{ $index + 1 }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $berita->title }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $berita->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="/admin/berita/{{ $berita->id }}/edit" class="text-amber-600 font-semibold hover:underline">Edit</a>
                                <form action="/admin/berita/{{ $berita->id }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-6 text-center text-slate-500">
                                Belum ada data berita. Klik <strong>+ Tambah Berita</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>