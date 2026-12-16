<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::first();
        $featuredTeachers = Teacher::where('is_featured', true)->take(4)->get();
        if ($featuredTeachers->isEmpty()) {
            $featuredTeachers = Teacher::take(4)->get();
        }

        $totalTeachers = Teacher::count();
        $latestPosts = Post::with('author')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(3)
            ->get();
        $extracurriculars = Extracurricular::all();

        return view('public.home', compact(
            'profile',
            'featuredTeachers',
            'totalTeachers',
            'latestPosts',
            'extracurriculars'
        ));
    }

    public function teachers(Request $request)
    {
        $profile = SchoolProfile::first();
        $query = Teacher::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $teachers = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('public.teachers', compact('profile', 'teachers'));
    }

    public function posts(Request $request)
    {
        $profile = SchoolProfile::first();
        $query = Post::with('author')->where('status', 'published');

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        $posts = $query->latest('published_at')->paginate(9)->withQueryString();

        return view('public.posts', compact('profile', 'posts'));
    }

    public function showPost($slug)
    {
        $profile = SchoolProfile::first();
        $post = Post::with('author')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $recentPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('public.post-detail', compact('profile', 'post', 'recentPosts'));
    }

    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'parent_name' => 'required|string|max:100',
            'whatsapp_number' => 'required|string|max:25',
            'question' => 'required|string|max:1000',
        ]);

        Inquiry::create($validated);

        return redirect('/#kontak')->with('success', 'Pertanyaan Anda berhasil dikirim! Staf sekolah akan segera menghubungi Anda melalui WhatsApp.');
    }
}