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

    public function showPublik(string $slugOrId): View
    {
        $post = Post::with('user')
            ->where('slug', $slugOrId)
            ->orWhere('id', $slugOrId)
            ->firstOrFail();

        return view('pages.berita-detail', compact('post'));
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
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('berita', 'public');
        }

        Post::create([
            'user_id' => $request->user()->id,
            'title' => $validated['judul'],
            'slug' => Str::slug($validated['judul']) . '-' . Str::lower(Str::random(5)),
            'content' => $validated['konten'],
            'image' => $imagePath,
        ]);

        return redirect('/admin/dashboard')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $berita): View
    {
        return view('admin.berita-form', compact('berita'));
    }

    public function update(Request $request, Post $berita): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'title' => $validated['judul'],
            'content' => $validated['konten'],
        ];

        if ($request->hasFile('gambar')) {
            if ($berita->image) {
                Storage::disk('public')->delete($berita->image);
            }
            $data['image'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect('/admin/dashboard')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $berita): RedirectResponse
    {
        if ($berita->image) {
            Storage::disk('public')->delete($berita->image);
        }

        $berita->delete();

        return redirect('/admin/dashboard')->with('success', 'Berita berhasil dihapus.');
    }
}