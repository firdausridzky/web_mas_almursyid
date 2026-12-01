<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function indexPublik(): View
    {
        $beritas = Post::with('user')->latest()->get();

        return view('pages.berita', compact('beritas'));
    }

    public function dashboard(): View
    {
        $beritas = Post::with('user')->latest()->get();

        return view('admin.dashboard', compact('beritas'));
    }

    public function create(): View
    {
        return view('admin.berita-form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('berita', 'public');
        }

        Post::create([
            'user_id' => $request->user()->id,
            'judul' => $validated['judul'],
            'slug' => Str::slug($validated['judul']) . '-' . Str::lower(Str::random(5)),
            'ringkasan' => $validated['ringkasan'] ?? Str::limit(strip_tags($validated['konten']), 150),
            'konten' => $validated['konten'],
            'gambar' => $gambarPath,
        ]);

        return redirect('/admin/dashboard')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.berita-form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'judul' => $validated['judul'],
            'ringkasan' => $validated['ringkasan'] ?? Str::limit(strip_tags($validated['konten']), 150),
            'konten' => $validated['konten'],
        ];

        if ($request->hasFile('gambar')) {
            if ($post->gambar) {
                Storage::disk('public')->delete($post->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $post->update($data);

        return redirect('/admin/dashboard')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        if ($post->gambar) {
            Storage::disk('public')->delete($post->gambar);
        }

        $post->delete();

        return redirect('/admin/dashboard')->with('success', 'Berita berhasil dihapus.');
    }
}