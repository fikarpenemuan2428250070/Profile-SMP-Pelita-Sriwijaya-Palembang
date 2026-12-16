@extends('layouts.public')

@section('title', $post->title . ' - ' . ($profile->school_name ?? 'SMP Pelita Sriwijaya Palembang'))

@section('content')
<section class="py-12 sm:py-16 site-container">
    <!-- Navigasi Kembali -->
    <div class="mb-6">
        <a href="{{ route('public.posts') }}" style="color: var(--color-primary);" class="inline-flex items-center gap-2 text-sm font-bold hover:opacity-75 transition">
            <span>←</span>
            <span>Kembali ke Daftar Berita & Prestasi</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Konten Utama Artikel (Ukuran Card Tetap & Deskripsi Scrollable) -->
        <article class="lg:col-span-8 bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm h-[680px] sm:h-[740px] flex flex-col">
            @if($post->image)
                <div style="background-color: var(--color-primary);" class="w-full h-56 sm:h-72 md:h-80 bg-slate-900 overflow-hidden shrink-0">
                    <img src="{{ asset('storage/' . $post->image) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover object-center">
                </div>
            @endif

            <div class="p-6 sm:p-8 flex-1 min-h-0 flex flex-col">
                <div class="flex flex-wrap items-center gap-3 text-xs mb-3 shrink-0">
                    <span style="background-color: var(--color-primary);" class="text-white font-bold px-3 py-1 rounded-lg">
                        {{ $post->category }}
                    </span>
                    <span class="text-slate-500">
                        {{ $post->published_at?->translatedFormat('d F Y') }}
                    </span>
                    @if($post->user?->name)
                        <span class="text-slate-400">• Oleh {{ $post->user->name }}</span>
                    @endif
                </div>

                <h1 style="color: var(--color-primary);" class="text-xl sm:text-2xl lg:text-3xl font-extrabold leading-snug mb-4 shrink-0 safe-wrap">
                    {{ $post->title }}
                </h1>

                <div class="flex-1 min-h-0 overflow-y-auto pr-2 border-t border-slate-100 pt-4">
                    <div class="prose prose-slate max-w-none text-slate-700 text-sm sm:text-base leading-relaxed space-y-4 safe-wrap">
                        @if($post->content !== strip_tags($post->content))
                            {!! $post->content !!}
                        @else
                            {!! nl2br(e($post->content)) !!}
                        @endif
                    </div>
                </div>
            </div>
        </article>

        <!-- Sidebar Berita Lainnya -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h2 style="color: var(--color-primary);" class="text-lg font-extrabold pb-3 mb-4 border-b border-slate-100">
                    Berita & Prestasi Lainnya
                </h2>

                <div class="space-y-4">
                    @forelse($recentPosts as $recent)
                        <a href="{{ route('public.posts.show', $recent->slug) }}" class="group flex items-start gap-3.5">
                            <div style="background-color: var(--color-primary);" class="w-20 h-16 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                                @if($recent->image)
                                    <img src="{{ asset('storage/' . $recent->image) }}"
                                         alt="{{ $recent->title }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-200">
                                @else
                                    <span style="color: var(--color-accent);" class="text-[10px] font-bold uppercase px-1 text-center">PS</span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-[11px] font-semibold text-slate-400 block">
                                    {{ $recent->published_at?->translatedFormat('d M Y') }}
                                </span>
                                <h3 style="color: var(--color-primary);" class="text-sm font-bold leading-snug clamp-2 safe-wrap group-hover:opacity-75 transition mt-0.5">
                                    {{ $recent->title }}
                                </h3>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada berita lainnya.</p>
                    @endforelse
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('public.posts') }}" style="color: var(--color-primary);" class="inline-flex items-center gap-1.5 text-sm font-bold hover:opacity-75 transition">
                        <span>Lihat Semua Berita</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection