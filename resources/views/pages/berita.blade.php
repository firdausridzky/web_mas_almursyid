@extends('layouts.app')

@section('title', 'Berita & Pengumuman — MAS Al Mursyid')

@section('content')
    <section class="bg-emerald-900 text-white py-14">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl font-bold mb-2">Berita & Pengumuman</h1>
            <p class="text-emerald-100 text-sm">Informasi kegiatan, prestasi, dan pengumuman resmi MAS Al Mursyid.</p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 py-12">
        <div class="grid md:grid-cols-3 gap-6">
            @for ($i = 1; $i <= 6; $i++)
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                    <div class="h-44 bg-emerald-100 flex items-center justify-center text-emerald-700 font-medium text-sm">
                        Foto Berita {{ $i }}
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-slate-500 mb-1">30 November 2026</p>
                        <h2 class="font-bold text-slate-900 text-lg mb-2">Kegiatan Madrasah ke-{{ $i }}</h2>
                        <p class="text-sm text-slate-600 mb-4">Ringkasan singkat berita kegiatan atau pengumuman terbaru untuk siswa dan wali murid.</p>
                        <a href="/berita/1" class="text-emerald-700 font-semibold text-sm hover:underline">Baca selengkapnya</a>
                    </div>
                </article>
            @endfor
        </div>
    </section>
@endsection