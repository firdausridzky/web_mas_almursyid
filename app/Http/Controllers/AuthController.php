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
        $berita = is_numeric($slugOrId)
            ? Post::with('user')->findOrFail((int) $slugOrId)
            : Post::with('user')->where('slug', $slugOrId)->firstOrFail();

        return view('pages.berita-detail', compact('berita'));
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
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'content' => ['required', 'string'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('berita', 'public');
        }

        Post::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'image' => $imagePath,
            'content' => $validated['content'],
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
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'content' => ['required', 'string'],
        ]);

        $data = [
            'title' => $validated['title'],
            'content' => $validated['content'],
        ];

        if ($validated['title'] !== $berita->title) {
            $data['slug'] = $this->generateUniqueSlug($validated['title'], $berita->id);
        }

        if ($request->hasFile('image')) {
            if ($berita->image) {
                Storage::disk('public')->delete($berita->image);
            }
            $data['image'] = $request->file('image')->store('berita', 'public');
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

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'berita';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }
}