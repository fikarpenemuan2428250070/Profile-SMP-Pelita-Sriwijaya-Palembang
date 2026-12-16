<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $query = Post::with('author')->latest();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $posts = $query->get();
        return view('portal.posts', compact('posts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending,published',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($user->role !== 'admin' && $validated['status'] === 'published') {
            $validated['status'] = 'pending';
        }

        $validated['user_id'] = $user->id;
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(4));
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($validated);
        return back()->with('success', 'Artikel berhasil disimpan.');
    }

    public function update(Request $request, Post $post)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if($user->role !== 'admin' && $post->user_id !== $user->id, 403);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'content' => 'required|string',
            'status' => 'required|in:draft,pending,published',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
        ]);

        if ($user->role !== 'admin' && $validated['status'] === 'published') {
            $validated['status'] = 'pending';
        }

        if ($validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);
        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function approve(Post $post)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if($user->role !== 'admin', 403, 'Hanya Admin Utama yang dapat menyetujui publikasi.');

        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Berita berhasil disetujui dan diterbitkan ke halaman publik.');
    }

    public function destroy(Post $post)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_if($user->role !== 'admin' && $post->user_id !== $user->id, 403);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}