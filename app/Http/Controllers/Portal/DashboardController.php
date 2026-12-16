<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTeachers = Teacher::count();
        $publishedPosts = Post::where('status', 'published')->count();
        $pendingPostsCount = Post::where('status', 'pending')->count();
        $unreadInquiriesCount = Inquiry::where('status', 'belum_dibalas')->count();

        $pendingPosts = Post::with('author')->where('status', 'pending')->latest()->take(5)->get();
        $recentInquiries = Inquiry::where('status', 'belum_dibalas')->latest()->take(5)->get();

        return view('portal.dashboard', compact(
            'totalTeachers',
            'publishedPosts',
            'pendingPostsCount',
            'unreadInquiriesCount',
            'pendingPosts',
            'recentInquiries'
        ));
    }
}