@extends('layouts.portal')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="mb-8">
    <p class="text-sm text-slate-500">Selamat datang kembali, {{ auth()->user()->name }}</p>
    <h1 class="text-3xl font-extrabold text-[#0B1E3B] mt-1">Ringkasan Dashboard</h1>
    <p class="text-sm text-slate-600 mt-1">Kelola informasi dan kabar baik sekolah dalam satu tempat.</p>
</div>

<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <span class="text-xs font-bold text-slate-500 uppercase">Total Guru & Staf</span>
        <p class="text-3xl font-extrabold text-[#0B1E3B] mt-2">{{ $totalTeachers }}</p>
        <p class="text-xs text-slate-400 mt-1">Pendidik & tenaga kependidikan</p>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <span class="text-xs font-bold text-slate-500 uppercase">Artikel Terbit</span>
        <p class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $publishedPosts }}</p>
        <p class="text-xs text-slate-400 mt-1">Tayang di halaman publik</p>
    </div>

    <div class="bg-amber-50/70 p-6 rounded-2xl border border-amber-200 shadow-sm">
        <span class="text-xs font-bold text-amber-800 uppercase">Menunggu Approval</span>
        <p class="text-3xl font-extrabold text-amber-700 mt-2">{{ $pendingPostsCount }}</p>
        <p class="text-xs text-amber-700/80 mt-1">Perlu ditinjau Admin Utama</p>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <span class="text-xs font-bold text-slate-500 uppercase">Pesan Baru Wali Murid</span>
        <p class="text-3xl font-extrabold text-[#0B1E3B] mt-2">{{ $unreadInquiriesCount }}</p>
        <p class="text-xs text-slate-400 mt-1">Belum ditindaklanjuti</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Antrean Approval Berita -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg text-[#0B1E3B]">Berita Menunggu Persetujuan</h2>
            <a href="{{ route('portal.posts.index') }}" class="text-xs font-bold text-[#0B1E3B] hover:underline">Kelola Semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($pendingPosts as $post)
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-sm text-[#0B1E3B]">{{ $post->title }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Oleh {{ $post->author->name ?? 'Admin Sekolah' }} • {{ $post->category }}</p>
                </div>
                @if(auth()->user()->role === 'admin')
                <form action="{{ route('portal.posts.approve', $post) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-lg shrink-0">
                        Approve & Publish
                    </button>
                </form>
                @endif
            </div>
            @empty
            <p class="text-sm text-slate-500 py-4 text-center">Tidak ada artikel yang menunggu persetujuan.</p>
            @endforelse
        </div>
    </div>

    <!-- Pesan Terbaru Wali Murid -->
    @if(auth()->user()->role === 'admin')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg text-[#0B1E3B]">Pesan Masuk Wali Murid</h2>
            <a href="{{ route('portal.inquiries.index') }}" class="text-xs font-bold text-[#0B1E3B] hover:underline">Lihat Kotak Masuk →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentInquiries as $inq)
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-[#0B1E3B]">{{ $inq->parent_name }}</span>
                    <span class="text-xs text-slate-400">{{ $inq->whatsapp_number }}</span>
                </div>
                <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $inq->question }}</p>
            </div>
            @empty
            <p class="text-sm text-slate-500 py-4 text-center">Semua pesan wali murid sudah dibalas.</p>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endsection