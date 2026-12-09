<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    // Menampilkan daftar semua artikel untuk publik
    public function index()
    {
        $posts = Article::latest()->get();

        return view('blog.index', compact('posts'));
    }

    // Menampilkan detail artikel
    public function show(Article $article)
    {
        return view('blog.show', ['post' => $article]);
    }

    // Khusus admin: menampilkan form artikel baru
    public function create()
    {
        return view('blog.create');
    }

    // Khusus admin: menyimpan artikel baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'excerpt' => 'required|string|max:300',
            'content' => 'required|string',
            'read_time' => 'nullable|string|max:50',
        ]);

        // Upload gambar utama artikel
        $imagePath = $request->file('image')->store('images/blog', 'public');

        Article::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . rand(1000, 9999),
            'category' => $validated['category'],
            'image' => $imagePath,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author' => Auth::user()->name ?? 'Tim Vibe Crew',
            'read_time' => $validated['read_time'] ?? '4 Menit Baca',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Artikel berhasil diterbitkan!');
    }

    // Khusus admin: menghapus artikel yang sudah usang
    public function destroy($id)
{
    $article = Article::findOrFail($id);

    // Hapus gambar artikel dari storage
    if ($article->image && Storage::disk('public')->exists($article->image)) {
        Storage::disk('public')->delete($article->image);
    }

    // Hapus artikel dari database
    $article->delete();

    return redirect()->route('admin.dashboard')
        ->with('success', 'Artikel berhasil dihapus.');
}
}
