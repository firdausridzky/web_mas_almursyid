@extends('layouts.app')

@section('title', $berita->title . ' — MAS Al Mursyid')

@section('content')
    <article class="max-w-4xl mx-auto px-4 py-12">
        <a href="/berita" class="inline-block text-sm text-emerald-700 font-semibold hover:underline mb-6">
            ← Kembali ke Daftar Berita
        </a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @if ($berita->image)
                <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="w-full h-72 object-cover">
            @endif

            <div class="p-6 md:p-8">
                <p class="text-xs text-slate-500 mb-2">
                    {{ $berita->created_at->format('d F Y') }}
                    @if ($berita->user)
                        • Oleh {{ $berita->user->name }}
                    @endif
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-6">{{ $berita->title }}</h1>
                <div class="text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $berita->content }}
                </div>
            </div>
        </div>
    </article>
@endsection