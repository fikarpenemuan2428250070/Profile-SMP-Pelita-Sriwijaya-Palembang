@extends('layouts.public')

@section('title', 'Berita & Prestasi - ' . ($profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang'))

@section('content')
    <!-- Header Halaman -->
    <section style="background-color: var(--color-primary);" class="text-white py-14 sm:py-16">
        <div class="site-container">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-white mb-4 transition">
                <span>←</span>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="max-w-3xl">
                <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase block mb-2">Kabar Dari Sekolah</span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Berita & Prestasi</h1>
                <p class="text-slate-300 mt-3 text-sm sm:text-base leading-relaxed">
                    Informasi kegiatan sekolah, pengumuman akademik, serta beragam prestasi membanggakan siswa-siswi {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}.
                </p>
            </div>
        </div>
    </section>

    <!-- Daftar Berita & Prestasi -->
    <section class="py-16 site-container">
        <!-- Filter & Pencarian -->
        <form action="{{ route('public.posts') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm mb-8 flex flex-col sm:flex-row gap-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari judul berita atau prestasi..."
                   class="flex-1 rounded-xl border-slate-300 text-sm focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
            <select name="category" class="sm:w-56 rounded-xl border-slate-300 text-sm focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
                <option value="">Semua Kategori</option>
                <option value="Kegiatan Sekolah" {{ request('category') === 'Kegiatan Sekolah' ? 'selected' : '' }}>Kegiatan Sekolah</option>
                <option value="Prestasi" {{ request('category') === 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                <option value="Pengumuman" {{ request('category') === 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" style="background-color: var(--color-primary);" class="px-5 py-2.5 rounded-xl text-white text-sm font-bold hover:opacity-95 transition">
                    Cari
                </button>
                @if(request()->filled('search') || request()->filled('category'))
                    <a href="{{ route('public.posts') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Grid Kartu Berita (Seragam dengan Beranda) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @forelse($posts as $post)
                <article class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col min-w-0">
                    <div style="background-color: var(--color-primary);" class="card-media-post flex items-center justify-center overflow-hidden shrink-0">
                        @if($post->image)
                            <img src="{{ Storage::disk('s3')->url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        @else
                            <span style="color: var(--color-accent);" class="font-bold tracking-widest text-xs uppercase px-4 text-center">
                                {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya' }}
                            </span>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 text-xs mb-2.5">
                                <span style="color: var(--color-primary);" class="bg-slate-100 font-bold px-2.5 py-1 rounded-md shrink-0">{{ $post->category }}</span>
                                <span class="text-slate-400 truncate">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                            </div>
                            <h2 style="color: var(--color-primary); min-height: 3.1rem;" class="font-bold text-base sm:text-lg leading-snug mb-2 clamp-2 safe-wrap">
                                {{ $post->title }}
                            </h2>
                            <p style="min-height: 2.6rem;" class="text-sm text-slate-600 leading-relaxed clamp-2 safe-wrap mb-4">
                                {{ Str::limit(strip_tags($post->content), 110) }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-100">
                            <a href="{{ route('public.posts.show', $post->slug) }}" style="color: var(--color-primary);" class="inline-flex items-center gap-1.5 text-sm font-bold hover:opacity-75 transition">
                                <span>Baca selengkapnya</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
                    <p class="text-slate-500 font-medium">Belum ada berita atau prestasi yang diterbitkan.</p>
                </div>
            @endforelse
        </div>

        @if(method_exists($posts, 'hasPages') && $posts->hasPages())
            <div class="mt-10">
                {{ $posts->withQueryString()->links() }}
            </div>
        @endif
    </section>
@endsection