@extends('layouts.app')

@section('title', 'Profil Sekolah — MAS Al Mursyid')

@section('content')
    <section class="bg-emerald-900 text-white py-14">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-3xl font-bold mb-2">Profil MAS Al Mursyid</h1>
            <p class="text-emerald-100 text-sm">Mengenal visi, misi, dan identitas Madrasah Aliyah Swasta Al Mursyid.</p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h2 class="text-xl font-bold text-emerald-900 mb-3">Visi</h2>
            <p class="text-slate-600 leading-relaxed">
                Terwujudnya peserta didik yang beriman, bertakwa, berakhlak mulia, unggul dalam prestasi akademik, serta terampil menghadapi perkembangan zaman.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h2 class="text-xl font-bold text-emerald-900 mb-3">Misi</h2>
            <ul class="list-disc list-inside text-slate-600 space-y-2">
                <li>Menyelenggarakan pembelajaran aktif berbasis nilai keislaman.</li>
                <li>Mengembangkan potensi akademik dan non-akademik siswa.</li>
                <li>Membentuk karakter disiplin, jujur, dan peduli lingkungan.</li>
            </ul>
        </div>
    </section>
@endsection