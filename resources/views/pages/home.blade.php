@extends('layouts.app')

@section('title', 'Beranda — MAS Al Mursyid')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-emerald-800 to-emerald-950 text-white py-20">
        <div class="max-w-6xl mx-auto px-4 text-center md:text-left">
            <span class="inline-block bg-emerald-700/70 text-emerald-100 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                Madrasah Aliyah Swasta
            </span>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">
                Selamat Datang di Website Resmi MAS Al Mursyid
            </h1>
            <p class="text-emerald-100 max-w-2xl mb-8 text-base md:text-lg">
                Mencetak generasi berakhlak mulia, cerdas, dan siap menghadapi tantangan masa depan berbasis nilai keislaman dan ilmu pengetahuan.
            </p>
            <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                <a href="#profil" class="bg-white text-emerald-900 font-semibold px-6 py-3 rounded-lg hover:bg-emerald-50 transition">
                    Tentang Sekolah
                </a>
                <a href="#berita" class="border border-emerald-400 text-white font-semibold px-6 py-3 rounded-lg hover:bg-emerald-800 transition">
                    Berita Terbaru
                </a>
            </div>
        </div>
    </section>

    {{-- Keunggulan / Profil Singkat --}}
    <section id="profil" class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="text-2xl font-bold text-slate-900 mb-8 text-center">Mengapa MAS Al Mursyid?</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-lg text-emerald-900 mb-2">Kurikulum Terpadu</h3>
                <p class="text-slate-600 text-sm">Memadukan pendidikan umum nasional dengan penguatan ilmu agama Islam.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-lg text-emerald-900 mb-2">Tenaga Pendidik Kompeten</h3>
                <p class="text-slate-600 text-sm">Didampingi oleh guru berpengalaman yang membimbing akademik maupun karakter siswa.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-lg text-emerald-900 mb-2">Kegiatan Ekstrakurikuler</h3>
                <p class="text-slate-600 text-sm">Wadah pengembangan minat, bakat, kepemimpinan, dan kreativitas peserta didik.</p>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru (Sementara dummy, nanti disambung ke database) --}}
    <section id="berita" class="bg-white border-t border-slate-200 py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-slate-900 mb-8">Berita & Pengumuman Terbaru</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @for ($i = 1; $i <= 3; $i++)
                    <article class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden">
                        <div class="h-40 bg-emerald-100 flex items-center justify-center text-emerald-700 font-medium text-sm">
                            Gambar Berita {{ $i }}
                        </div>
                        <div class="p-5">
                            <p class="text-xs text-slate-500 mb-1">30 November 2026</p>
                            <h3 class="font-bold text-slate-900 mb-2">Judul Berita Sekolah {{ $i }}</h3>
                            <p class="text-sm text-slate-600 mb-4">Ringkasan singkat kegiatan atau pengumuman terbaru di MAS Al Mursyid.</p>
                            <a href="#" class="text-emerald-700 font-semibold text-sm hover:underline">Baca selengkapnya</a>
                        </div>
                    </article>
                @endfor
            </div>
        </div>
    </section>
@endsection