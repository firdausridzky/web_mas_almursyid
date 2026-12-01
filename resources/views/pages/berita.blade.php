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
            @forelse ($beritas as $berita)
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                    @if ($berita->image)
                        <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="h-44 w-full object-cover">
                    @else
                        <div class="h-44 bg-emerald-100 flex items-center justify-center text-emerald-700 font-medium text-sm">
                            Berita MAS Al Mursyid
                        </div>
                    @endif

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">{{ $berita->created_at->format('d F Y') }}</p>
                            <h2 class="font-bold text-slate-900 text-lg mb-2">{{ $berita->title }}</h2>
                            <p class="text-sm text-slate-600 mb-4">
                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->content), 110) }}
                            </p>
                        </div>
                        <a href="/berita/{{ $berita->slug }}" class="text-emerald-700 font-semibold text-sm hover:underline">
                            Baca selengkapnya
                        </a>
                    </div>
                </article>
            @empty
                <div class="md:col-span-3 bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                    Belum ada berita atau pengumuman yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </section>
@endsection