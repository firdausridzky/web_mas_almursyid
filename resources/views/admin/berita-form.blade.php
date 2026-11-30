<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Berita — Admin MAS Al Mursyid</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Tambah / Edit Berita</h1>
            <a href="/admin/dashboard" class="text-sm text-emerald-700 font-semibold hover:underline">← Kembali</a>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Judul Berita</label>
                <input type="text" id="title" name="title" required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                    placeholder="Contoh: Penerimaan Peserta Didik Baru MAS Al Mursyid">
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Gambar Utama</label>
                <input type="file" id="image" name="image" accept="image/*"
                    class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-800 file:font-semibold hover:file:bg-emerald-100">
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-slate-700 mb-1">Isi Berita</label>
                <textarea id="content" name="content" rows="6" required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                    placeholder="Tuliskan isi berita atau pengumuman lengkap di sini..."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="/admin/dashboard" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-800 text-white text-sm font-semibold hover:bg-emerald-900">
                    Simpan Berita
                </button>
            </div>
        </form>
    </div>
</body>
</html>