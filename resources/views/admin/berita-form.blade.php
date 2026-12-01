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
            <h1 class="text-2xl font-bold text-slate-900">
                {{ isset($berita) ? 'Edit Berita' : 'Tambah Berita' }}
            </h1>
            <a href="/admin/dashboard" class="text-sm text-emerald-700 font-semibold hover:underline">← Kembali</a>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ isset($berita) ? route('admin.berita.update', $berita->id) : route('admin.berita.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-5"
        >
            @csrf
            @if (isset($berita))
                @method('PUT')
            @endif

            <div>
                <label for="judul" class="block text-sm font-medium text-slate-700 mb-1">Judul Berita</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $berita->title ?? '') }}" required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                    placeholder="Contoh: Penerimaan Peserta Didik Baru MAS Al Mursyid">
            </div>

            <div>
                <label for="gambar" class="block text-sm font-medium text-slate-700 mb-1">Gambar Utama</label>
                @if (isset($berita) && $berita->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="h-28 rounded-lg object-cover border border-slate-200">
                    </div>
                @endif
                <input type="file" id="gambar" name="gambar" accept="image/*"
                    class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-800 file:font-semibold hover:file:bg-emerald-100">
            </div>

            <div>
                <label for="konten" class="block text-sm font-medium text-slate-700 mb-1">Isi Berita</label>
                <textarea id="konten" name="konten" rows="6" required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                    placeholder="Tuliskan isi berita atau pengumuman lengkap di sini...">{{ old('konten', $berita->content ?? '') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="/admin/dashboard" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-800 text-white text-sm font-semibold hover:bg-emerald-900">
                    {{ isset($berita) ? 'Perbarui Berita' : 'Simpan Berita' }}
                </button>
            </div>
        </form>
    </div>
</body>
</html>