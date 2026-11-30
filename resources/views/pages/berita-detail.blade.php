@extends('layouts.app')

@section('title', 'Detail Berita — MAS Al Mursyid')

@section('content')
    <article class="max-w-3xl mx-auto px-4 py-12">
        <a href="/berita" class="text-sm text-emerald-700 font-semibold hover:underline">← Kembali ke daftar berita</a>
        <h1 class="text-3xl font-bold text-slate-900 mt-4 mb-2">Judul Berita Kegiatan MAS Al Mursyid</h1>
        <p class="text-sm text-slate-500 mb-6">Dipublikasikan pada 30 November 2026 • Oleh Admin</p>

        <div class="h-64 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-700 font-medium mb-6">
            Foto Utama Berita
        </div>

        <div class="text-slate-700 leading-relaxed space-y-4">
            <p>Ini adalah tampilan isi lengkap berita atau pengumuman MAS Al Mursyid. Nantinya bagian judul, tanggal, foto, dan isi artikel akan diisi otomatis dari database melalui Controller yang dibuat oleh rekan kelompokmu.</p>
        </div>
    </article>
@endsection