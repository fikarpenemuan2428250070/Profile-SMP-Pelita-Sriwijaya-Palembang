@extends('layouts.public')
@section('content')
@php
    $heroTitleClass = match($profile?->hero_title_size ?? 'normal') {
        'large' => 'text-4xl sm:text-6xl lg:text-7xl',
        'xlarge' => 'text-5xl sm:text-6xl lg:text-[4.5rem]',
        default => 'text-4xl sm:text-5xl lg:text-6xl',
    };
    $principalPhotoSize = $profile?->principal_photo_size ?? 'large';
@endphp
<!-- 1. HERO SECTION -->
<section id="beranda" style="background-color: var(--color-primary);" class="relative text-white pt-16 pb-28 lg:pt-24 lg:pb-36 overflow-hidden">
    @if($profile?->hero_image)
        <img src="{{ Storage::disk('s3')->url($profile->hero_image) }}" alt="Kampus SMP Pelita Sriwijaya" class="absolute inset-0 w-full h-full object-cover opacity-55">
        <div style="background: linear-gradient(95deg, rgba(11,30,59,0.90) 0%, rgba(11,30,59,0.72) 55%, rgba(11,30,59,0.42) 100%);" class="absolute inset-0"></div>
    @else
        <div style="background: linear-gradient(135deg, var(--color-primary) 20%, rgba(11,30,59,0.82) 100%);" class="absolute inset-0"></div>
    @endif
    <div class="relative site-container">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-semibold tracking-wider text-slate-200 mb-6">
                <span style="background-color: var(--color-accent);" class="w-2 h-2 rounded-full"></span>
                <span>BERKARAKTER · BERILMU · BERPRESTASI</span>
            </div>
            <h1 class="{{ $heroTitleClass }} font-extrabold leading-tight tracking-tight mb-6 safe-wrap">
                {{ $profile?->hero_title ?? 'Membentuk Generasi Unggul, Berkarakter, dan Berprestasi' }}
            </h1>
            <p class="text-base sm:text-lg text-slate-200 leading-relaxed mb-8 safe-wrap">
                {{ $profile?->hero_subtitle ?? 'Bersama SMP Pelita Sriwijaya Palembang, tumbuhkan potensi terbaik putra-putri Anda dalam lingkungan belajar yang inspiratif.' }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#profil" style="background-color: var(--color-accent); color: var(--color-primary);" class="inline-flex items-center justify-center gap-2 hover:opacity-95 font-bold px-7 py-3.5 rounded-xl transition shadow-lg">
                    <span>Jelajahi Profil</span>
                    <span>→</span>
                </a>
                <a href="#kontak" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white font-semibold px-7 py-3.5 rounded-xl transition">
                    <span>Tanya Informasi Sekolah</span>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- 2. FLOATING HIGHLIGHT BAR -->
<section class="relative z-10 site-container -mt-14">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="flex items-start gap-4">
            <div style="color: var(--color-accent);" class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">A</div>
            <div>
                <h3 style="color: var(--color-primary);" class="font-bold">{{ $profile?->accreditation ?? 'Terakreditasi A' }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Komitmen mutu pendidikan</p>
            </div>
        </div>
        <div class="flex items-start gap-4">
            <div style="color: var(--color-accent);" class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">{{ $totalTeachers }}</div>
            <div>
                <h3 style="color: var(--color-primary);" class="font-bold">{{ $totalTeachers }} Guru & Staf</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pendidik berdedikasi</p>
            </div>
        </div>
        <div class="flex items-start gap-4">
            <div style="color: var(--color-accent);" class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">KM</div>
            <div>
                <h3 style="color: var(--color-primary);" class="font-bold">{{ $profile?->curriculum ?? 'Kurikulum Merdeka' }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Belajar sesuai potensi</p>
            </div>
        </div>
        <div class="flex items-start gap-4">
            <div style="color: var(--color-accent);" class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">★</div>
            <div>
                <h3 style="color: var(--color-primary);" class="font-bold">Berkarakter & Berprestasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Bekal untuk masa depan</p>
            </div>
        </div>
    </div>
</section>
<!-- 3. SAMBUTAN KEPSEK & PROFIL SEKOLAH -->
<section id="profil" class="py-20 site-container" x-data="{ openTab: 'history' }">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-100">
            <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Sambutan Kepala Sekolah</span>
            @if($principalPhotoSize === 'large')
                <div class="mt-4">
                    @if($profile?->principal_photo)
                        <div class="w-full aspect-[4/5] rounded-2xl overflow-hidden shadow-sm border border-slate-100 bg-slate-100">
                            <img src="{{ Storage::disk('s3')->url($profile->principal_photo) }}"
                                 alt="{{ $profile->principal_name }}"
                                 class="w-full h-full object-cover object-top">
                        </div>
                    @else
                        <div style="background-color: var(--color-primary); color: var(--color-accent);" class="w-full aspect-[4/5] rounded-2xl flex items-center justify-center font-bold text-4xl">KS</div>
                    @endif
                    <div class="mt-4">
                        <h3 style="color: var(--color-primary);" class="font-bold text-xl">{{ $profile?->principal_name ?? 'Kepala Sekolah' }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kepala {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}</p>
                    </div>
                </div>
            @elseif($principalPhotoSize === 'medium')
                <div class="mt-5 flex flex-col sm:flex-row sm:items-center gap-5">
                    @if($profile?->principal_photo)
                        <img src="{{ Storage::disk('s3')->url($profile->principal_photo) }}"
                             alt="{{ $profile->principal_name }}"
                             class="w-32 h-40 sm:w-36 sm:h-44 rounded-2xl object-cover object-top shadow-sm shrink-0">
                    @else
                        <div style="background-color: var(--color-primary); color: var(--color-accent);" class="w-32 h-40 rounded-2xl flex items-center justify-center font-bold text-3xl shrink-0">KS</div>
                    @endif
                    <div>
                        <h3 style="color: var(--color-primary);" class="font-bold text-xl leading-snug">{{ $profile?->principal_name ?? 'Kepala Sekolah' }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Kepala {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}</p>
                    </div>
                </div>
            @else
                <div class="mt-5 flex items-center gap-4">
                    @if($profile?->principal_photo)
                        <img src="{{ Storage::disk('s3')->url($profile->principal_photo) }}"
                             alt="{{ $profile->principal_name }}"
                             class="w-24 h-24 rounded-2xl object-cover object-top shrink-0">
                    @else
                        <div style="background-color: var(--color-primary); color: var(--color-accent);" class="w-24 h-24 rounded-2xl flex items-center justify-center font-bold text-2xl shrink-0">KS</div>
                    @endif
                    <div>
                        <h3 style="color: var(--color-primary);" class="font-bold text-lg">{{ $profile?->principal_name ?? 'Kepala Sekolah' }}</h3>
                        <p class="text-xs text-slate-500">Kepala {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}</p>
                    </div>
                </div>
            @endif
            <blockquote style="border-color: var(--color-accent);" class="mt-6 text-slate-600 italic leading-relaxed border-l-4 pl-4 safe-wrap">
                "{{ $profile?->principal_quote ?? 'Tugas kami adalah mendampingi mereka untuk tumbuh, berkarya, dan memberi makna.' }}"
            </blockquote>
        </div>
        <div class="lg:col-span-7">
            <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Mengenal Sekolah Kami</span>
            <h2 style="color: var(--color-primary);" class="text-3xl sm:text-4xl font-extrabold mt-2">Tempat tumbuhnya generasi hebat</h2>
            <p class="text-slate-600 mt-3 leading-relaxed">
                SMP Pelita Sriwijaya hadir di Kota Palembang untuk menghadirkan pendidikan berkualitas yang memadukan keunggulan akademik, pembentukan karakter, dan pengembangan bakat.
            </p>
            <div class="mt-6 space-y-3">
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button @click="openTab = openTab === 'history' ? '' : 'history'" style="color: var(--color-primary);" class="w-full px-5 py-4 flex items-center justify-between text-left font-bold">
                        <span>Sejarah Sekolah</span>
                        <span style="color: var(--color-accent);" class="text-xl" x-text="openTab === 'history' ? '−' : '+'"></span>
                    </button>
                    <div x-show="openTab === 'history'" class="px-5 pb-4 text-sm text-slate-600 leading-relaxed whitespace-pre-line safe-wrap">
                        {{ $profile?->history }}
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button @click="openTab = openTab === 'vision' ? '' : 'vision'" style="color: var(--color-primary);" class="w-full px-5 py-4 flex items-center justify-between text-left font-bold">
                        <span>Visi & Misi</span>
                        <span style="color: var(--color-accent);" class="text-xl" x-text="openTab === 'vision' ? '−' : '+'"></span>
                    </button>
                    <div x-show="openTab === 'vision'" x-cloak class="px-5 pb-4 text-sm text-slate-600 leading-relaxed whitespace-pre-line safe-wrap">
                        {{ $profile?->vision_mission }}
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button @click="openTab = openTab === 'facilities' ? '' : 'facilities'" style="color: var(--color-primary);" class="w-full px-5 py-4 flex items-center justify-between text-left font-bold">
                        <span>Fasilitas Pendukung</span>
                        <span style="color: var(--color-accent);" class="text-xl" x-text="openTab === 'facilities' ? '−' : '+'"></span>
                    </button>
                    <div x-show="openTab === 'facilities'" x-cloak class="px-5 pb-4 text-sm text-slate-600 leading-relaxed whitespace-pre-line safe-wrap">
                        {{ $profile?->facilities }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 4. DIREKTORI GURU & STAF -->
<section id="guru"
    x-data="{
        activeTeacher: null,
        openTeacher(data) {
            this.activeTeacher = data;
            document.body.classList.add('overflow-hidden');
        },
        closeTeacher() {
            this.activeTeacher = null;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    @keydown.escape.window="closeTeacher()"
    class="py-20 bg-white border-y border-slate-100">
    <div class="site-container">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Pendidik Berdedikasi</span>
                <h2 style="color: var(--color-primary);" class="text-3xl sm:text-4xl font-extrabold mt-2">Mengenal Guru & Staf Kami</h2>
                <p class="text-slate-600 mt-2">Mendampingi setiap langkah, menginspirasi setiap mimpi. Klik kartu untuk melihat profil lengkap.</p>
            </div>
            <a href="{{ route('public.teachers') }}" style="color: var(--color-primary);" class="inline-flex items-center gap-2 font-bold hover:opacity-75 transition">
                <span>Lihat Semua Guru</span>
                <span>→</span>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredTeachers as $teacher)
                @php
                    $teacherPayload = [
                        'name'      => $teacher->name,
                        'nip'       => $teacher->nip ?? '',
                        'subject'   => $teacher->subject,
                        'status'    => $teacher->status ?? 'Guru Tetap',
                        'photo_url' => $teacher->photo ? Storage::disk('s3')->url($teacher->photo) : null,
                        'initials'  => strtoupper(substr($teacher->name, 0, 2)),
                    ];
                @endphp
                <div data-payload="{{ json_encode($teacherPayload) }}"
                     @click="openTeacher(JSON.parse($el.dataset.payload))"
                     role="button"
                     tabindex="0"
                     @keydown.enter.prevent="openTeacher(JSON.parse($el.dataset.payload))"
                     class="group cursor-pointer bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/80 hover:border-slate-300 hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col text-left">
                    <div class="relative card-media-teacher bg-slate-200/60 flex items-center justify-center overflow-hidden">
                        @if($teacher->photo)
                            <img src="{{ Storage::disk('s3')->url($teacher->photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                        @else
                            <div style="background-color: var(--color-primary); color: var(--color-accent);" class="w-20 h-20 rounded-full flex items-center justify-center font-bold text-2xl">
                                {{ strtoupper(substr($teacher->name, 0, 2)) }}
                            </div>
                        @endif
                        <span style="color: var(--color-primary);" class="absolute bottom-3 left-3 bg-white/95 text-xs font-bold px-3 py-1 rounded-lg shadow-sm">
                            {{ $teacher->status }}
                        </span>
                    </div>
                    <div class="p-5 bg-white flex-1 flex flex-col justify-between">
                        <div>
                            <h3 style="color: var(--color-primary);" class="font-bold text-base clamp-1 safe-wrap" title="{{ $teacher->name }}">{{ $teacher->name }}</h3>
                            <p class="text-sm text-slate-500 mt-1 clamp-1 safe-wrap" title="{{ $teacher->subject }}">{{ $teacher->subject }}</p>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-400 truncate">{{ $teacher->nip ? 'NIP: ' . $teacher->nip : 'Pendidik & Staf' }}</span>
                            <span style="color: var(--color-primary);" class="font-bold shrink-0 group-hover:translate-x-0.5 transition">Detail →</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <x-teacher-detail-modal />
</section>
<!-- 5. BERITA & PRESTASI TERBARU -->
<section id="berita" class="py-20 site-container">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Kabar Dari Sekolah</span>
            <h2 style="color: var(--color-primary);" class="text-3xl sm:text-4xl font-extrabold mt-2">Berita & Prestasi Terbaru</h2>
            <p class="text-slate-600 mt-2">Cerita inspiratif, kegiatan bermakna, dan pencapaian membanggakan.</p>
        </div>
        <a href="{{ route('public.posts') }}" style="color: var(--color-primary);" class="inline-flex items-center gap-2 font-bold hover:opacity-75 transition">
            <span>Jelajahi Berita</span>
            <span>→</span>
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        @foreach($latestPosts as $post)
            <article class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col">
                <div style="background-color: var(--color-primary);" class="card-media-post flex items-center justify-center overflow-hidden shrink-0">
                    @if($post->image)
                        <img src="{{ Storage::disk('s3')->url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    @else
                        <span style="color: var(--color-accent);" class="font-bold tracking-widest text-xs uppercase px-4 text-center">{{ $profile?->school_name ?? 'SMP Pelita Sriwijaya' }}</span>
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2.5 text-xs mb-2.5">
                            <span style="color: var(--color-primary);" class="bg-slate-100 font-bold px-2.5 py-1 rounded-md shrink-0">{{ $post->category }}</span>
                            <span class="text-slate-400 truncate">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                        </div>
                        <h3 style="color: var(--color-primary); min-height: 3.1rem;" class="font-bold text-base sm:text-lg leading-snug mb-2 clamp-2 safe-wrap">
                            {{ $post->title }}
                        </h3>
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
        @endforeach
    </div>
</section>
<!-- 6. EKSTRAKURIKULER & ORGANISASI -->
@php
    $ekskulAlign = in_array($profile?->ekskul_header_align, ['left', 'center', 'right'], true)
        ? $profile->ekskul_header_align
        : 'center';
@endphp
<section id="ekskul"
    x-data="{
        activeEkskul: null,
        activePhotoIndex: 0,
        openDetail(data) {
            this.activeEkskul = data;
            this.activePhotoIndex = 0;
            document.body.classList.add('overflow-hidden');
        },
        closeDetail() {
            this.activeEkskul = null;
            document.body.classList.remove('overflow-hidden');
        },
        nextPhoto() {
            if (!this.activeEkskul || !this.activeEkskul.photos.length) return;
            this.activePhotoIndex = (this.activePhotoIndex + 1) % this.activeEkskul.photos.length;
        },
        prevPhoto() {
            if (!this.activeEkskul || !this.activeEkskul.photos.length) return;
            this.activePhotoIndex = (this.activePhotoIndex - 1 + this.activeEkskul.photos.length) % this.activeEkskul.photos.length;
        }
    }"
    @keydown.escape.window="closeDetail()"
    style="background-color: var(--color-primary);"
    class="relative py-20 text-white overflow-hidden">
    @if($profile?->ekskul_bg_image)
        <img src="{{ Storage::disk('s3')->url($profile->ekskul_bg_image) }}"
             alt="Background Ekstrakurikuler"
             style="opacity: 0.45;"
             class="absolute inset-0 w-full h-full object-cover">
        <div style="background: linear-gradient(180deg, rgba(11,30,59,0.78) 0%, rgba(11,30,59,0.72) 100%);" class="absolute inset-0"></div>
    @endif
    <div class="relative site-container">
        <div @class([
            'text-left' => $ekskulAlign === 'left',
            'text-right' => $ekskulAlign === 'right',
            'text-center' => $ekskulAlign === 'center',
        ])>
            <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Ruang Eksplorasi & Kreasi</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold mt-2 safe-wrap">{{ $profile?->ekskul_title ?: 'Temukan Bakat, Kembangkan Potensi' }}</h2>
            <p @class([
                'text-slate-200 mt-3 safe-wrap max-w-2xl',
                'mr-auto' => $ekskulAlign === 'left',
                'ml-auto' => $ekskulAlign === 'right',
                'mx-auto' => $ekskulAlign === 'center',
            ])>{{ $profile?->ekskul_subtitle ?: 'Lebih dari sekadar belajar di kelas. Jadilah versi terbaik dirimu melalui berbagai pilihan ekstrakurikuler & organisasi SMP.' }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-12 items-stretch">
            @foreach($extracurriculars as $ekskul)
                @php
                    $photoUrls = $ekskul->getAllPhotoUrls();
                    $ekskulPayload = [
                        'name'        => $ekskul->name,
                        'tagline'     => $ekskul->tagline,
                        'description' => $ekskul->description ?? '',
                        'schedule'    => $ekskul->schedule ?? '',
                        'advisor'     => $ekskul->advisor ?? '',
                        'logo_url'    => $ekskul->logo ? Storage::disk('s3')->url($ekskul->logo) : null,
                        'photos'      => $photoUrls,
                    ];
                @endphp
                <div data-payload="{{ json_encode($ekskulPayload) }}"
                     @click="openDetail(JSON.parse($el.dataset.payload))"
                     role="button"
                     tabindex="0"
                     @keydown.enter.prevent="openDetail(JSON.parse($el.dataset.payload))"
                     class="group cursor-pointer bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl overflow-hidden flex flex-col justify-between hover:border-white/40 hover:-translate-y-1 transition duration-200 shadow-lg text-left">
                    <div>
                        <div class="relative bg-black/30 overflow-hidden flex items-center justify-center card-media-ekskul">
                            @if($ekskul->image)
                                <img src="{{ Storage::disk('s3')->url($ekskul->image) }}"
                                     alt="Kegiatan {{ $ekskul->name }}"
                                     @class([
                                         'w-full h-full group-hover:scale-105 transition duration-300',
                                         'object-contain p-2' => $ekskul->image_fit === 'contain',
                                         'object-cover' => $ekskul->image_fit !== 'contain',
                                         'object-top' => $ekskul->image_position === 'top',
                                         'object-bottom' => $ekskul->image_position === 'bottom',
                                         'object-center' => !in_array($ekskul->image_position, ['top', 'bottom']),
                                     ])>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-white/10 to-transparent">
                                    <span class="text-xs uppercase tracking-widest text-white/40 font-bold">{{ $ekskul->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="px-5 pb-4 relative {{ $ekskul->logo ? '' : 'pt-4' }}">
                            @if($ekskul->logo)
                                <div class="-mt-7 mb-2.5 rounded-2xl bg-white shadow-md border-2 border-white flex items-center justify-center overflow-hidden p-1.5" style="width: 52px; height: 52px;">
                                    <img src="{{ Storage::disk('s3')->url($ekskul->logo) }}" alt="Logo {{ $ekskul->name }}" class="w-full h-full object-contain">
                                </div>
                            @endif
                            <h3 class="font-bold text-lg text-white clamp-1 safe-wrap">{{ $ekskul->name }}</h3>
                            <p style="min-height: 2.6rem;" class="text-sm text-slate-200 mt-1 clamp-2 safe-wrap">{{ $ekskul->tagline }}</p>
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-black/25 border-t border-white/10 text-xs flex items-center justify-between gap-2">
                        <div class="space-y-0.5 truncate">
                            @if($ekskul->schedule)
                                <p style="color: var(--color-accent);" class="font-semibold truncate">🕒 {{ $ekskul->schedule }}</p>
                            @elseif($ekskul->advisor)
                                <p class="text-slate-300 truncate">👤 {{ $ekskul->advisor }}</p>
                            @else
                                <p class="text-slate-300">Kegiatan Siswa</p>
                            @endif
                        </div>
                        <span style="color: var(--color-accent);" class="font-bold shrink-0 group-hover:translate-x-0.5 transition">
                            Detail →
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- MODAL DETAIL & GALERI FOTO EKSTRAKURIKULER -->
    <div x-show="activeEkskul !== null"
         x-cloak
         @click.self="closeDetail()"
         style="z-index: 9000;"
         class="fixed inset-0 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <div x-show="activeEkskul !== null"
             x-data="{ fitMode: 'cover' }"
             x-effect="if (activeEkskul) fitMode = 'cover'"
             class="bg-white text-slate-800 rounded-2xl shadow-2xl relative modal-box-ekskul">
            <button type="button"
                    @click="closeDetail()"
                    aria-label="Tutup Detail"
                    class="absolute top-3.5 right-3.5 z-20 w-9 h-9 rounded-full bg-black/65 hover:bg-black/85 text-white flex items-center justify-center font-bold text-lg transition">
                ×
            </button>
            <template x-if="activeEkskul">
                <div class="flex flex-col h-full overflow-hidden">
                    <div class="bg-slate-900 relative modal-media-ekskul overflow-hidden flex items-center justify-center">
                        <template x-if="activeEkskul.photos.length > 0">
                            <div class="w-full h-full relative flex items-center justify-center">
                                <img :src="activeEkskul.photos[activePhotoIndex]"
                                     :alt="activeEkskul.name"
                                     :class="fitMode === 'contain' ? 'w-full h-full object-contain p-2' : 'w-full h-full object-cover object-center'">
                                <button type="button"
                                        @click="fitMode = fitMode === 'cover' ? 'contain' : 'cover'"
                                        class="absolute top-3.5 left-3.5 z-20 bg-black/60 hover:bg-black/80 text-white text-[11px] font-semibold px-3 py-1 rounded-full transition"
                                        x-text="fitMode === 'cover' ? 'Lihat Utuh' : 'Penuh Bingkai'">
                                </button>
                                <template x-if="activeEkskul.photos.length > 1">
                                    <div>
                                        <button type="button" @click="prevPhoto()" class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/85 text-white font-bold flex items-center justify-center">
                                            ‹
                                        </button>
                                        <button type="button" @click="nextPhoto()" class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/85 text-white font-bold flex items-center justify-center">
                                            ›
                                        </button>
                                        <span class="absolute bottom-3 right-3 bg-black/65 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                            <span x-text="activePhotoIndex + 1"></span> / <span x-text="activeEkskul.photos.length"></span>
                                        </span>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <template x-if="activeEkskul.photos.length === 0">
                            <div class="w-full h-full flex flex-col items-center justify-center text-white/50 px-6 text-center">
                                <span class="text-xs uppercase tracking-widest font-bold" x-text="activeEkskul.name"></span>
                            </div>
                        </template>
                    </div>
                    <div x-show="activeEkskul.photos.length > 1" class="bg-slate-950 px-4 flex items-center gap-2 overflow-x-auto modal-thumb-bar">
                        <div class="flex items-center gap-2">
                            <template x-for="(photo, idx) in activeEkskul.photos" :key="idx">
                                <button type="button"
                                        @click="activePhotoIndex = idx"
                                        :class="activePhotoIndex === idx ? 'ring-2 ring-[#D9A536] opacity-100' : 'opacity-55 hover:opacity-90'"
                                        class="rounded-lg overflow-hidden shrink-0 transition"
                                        style="width: 58px; height: 38px;">
                                    <img :src="photo" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6 modal-scroll-area flex flex-col">
                        <div class="flex items-center gap-3.5 shrink-0">
                            <template x-if="activeEkskul.logo_url">
                                <div class="rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1.5 shrink-0" style="width: 52px; height: 52px;">
                                    <img :src="activeEkskul.logo_url" :alt="activeEkskul.name" class="w-full h-full object-contain">
                                </div>
                            </template>
                            <div class="min-w-0 flex-1">
                                <h3 style="color: var(--color-primary);" class="text-lg sm:text-xl font-extrabold clamp-1 safe-wrap" :title="activeEkskul.name" x-text="activeEkskul.name"></h3>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5 clamp-1 safe-wrap" :title="activeEkskul.tagline" x-text="activeEkskul.tagline"></p>
                            </div>
                        </div>
                        <div x-show="activeEkskul.advisor || activeEkskul.schedule" class="flex flex-wrap gap-2 mt-3.5 text-xs shrink-0">
                            <template x-if="activeEkskul.advisor">
                                <span class="bg-slate-100 text-slate-700 font-semibold px-3 py-1 rounded-lg">
                                    👤 <span x-text="activeEkskul.advisor"></span>
                                </span>
                            </template>
                            <template x-if="activeEkskul.schedule">
                                <span class="bg-amber-50 text-amber-900 font-semibold px-3 py-1 rounded-lg">
                                    🕒 <span x-text="activeEkskul.schedule"></span>
                                </span>
                            </template>
                        </div>
                        <div class="mt-3.5 pt-3.5 border-t border-slate-100 flex-1 min-h-0 flex flex-col">
                            <h4 style="color: var(--color-primary);" class="text-xs font-bold uppercase tracking-wider mb-2 shrink-0">Keterangan & Program Kegiatan</h4>
                            <div class="flex-1 min-h-0 overflow-y-auto pr-2 rounded-xl bg-slate-50 p-3.5 border border-slate-100">
                                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line safe-wrap"
                                   x-text="(activeEkskul.description || '').trim()"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>
<!-- 7. KONTAK, PETA GOOGLE MAPS & FORMULIR TANYA INFORMASI SEKOLAH -->
@php
    $mapsData = $profile ? $profile->getMapsData() : [
        'direct_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode('SMP Pelita Sriwijaya Palembang'),
        'embed_url'  => 'https://maps.google.com/maps?q=' . urlencode('SMP Pelita Sriwijaya Palembang') . '&t=&z=16&ie=UTF8&iwloc=&output=embed',
    ];
@endphp
<section id="kontak" class="py-20 site-container">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5">
            <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Mari Terhubung</span>
            <h2 style="color: var(--color-primary);" class="text-3xl sm:text-4xl font-extrabold mt-2">Tanya Informasi Sekolah</h2>
            <p class="text-slate-600 mt-3 leading-relaxed">
                Kami siap membantu Anda mengenal SMP Pelita Sriwijaya Palembang lebih dekat. Hubungi kami langsung atau kirimkan pertanyaan Anda.
            </p>
            <div class="mt-8 space-y-5">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">📍</div>
                    <div>
                        <h4 style="color: var(--color-primary);" class="font-bold">Kunjungi Sekolah Kami</h4>
                        <a href="{{ $mapsData['direct_url'] }}" target="_blank" rel="noopener" class="text-sm text-slate-600 hover:text-[#0B1E3B] underline mt-0.5 block">
                            {{ $profile?->address ?? 'Palembang, Sumatera Selatan' }}
                        </a>
                        <a href="{{ $mapsData['direct_url'] }}" target="_blank" rel="noopener" style="color: var(--color-primary);" class="inline-flex items-center gap-1 text-xs font-bold mt-1.5 hover:underline">
                            <span>Buka Rute di Google Maps</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">📞</div>
                    <div>
                        <h4 style="color: var(--color-primary);" class="font-bold">Telepon & WhatsApp Resmi</h4>
                        <div class="flex flex-col text-sm mt-0.5 space-y-1">
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile?->phone ?? '') }}" class="text-slate-600 hover:underline">
                                Telepon: {{ $profile?->phone ?? '-' }}
                            </a>
                            <a href="https://wa.me/{{ $profile?->whatsapp ?? '' }}?text={{ urlencode('Halo Admin SMP Pelita Sriwijaya Palembang, saya ingin bertanya informasi sekolah.') }}" target="_blank" class="text-emerald-700 font-semibold hover:underline">
                                Chat WhatsApp Sekolah →
                            </a>
                        </div>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 font-bold">✉️</div>
                    <div>
                        <h4 style="color: var(--color-primary);" class="font-bold">Email Sekolah</h4>
                        <a href="mailto:{{ $profile?->email ?? '' }}?subject={{ urlencode('Pertanyaan Informasi SMP Pelita Sriwijaya') }}" class="text-sm text-slate-600 hover:underline mt-0.5 block">
                            {{ $profile?->email ?? '-' }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-7 rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-white">
                <div class="relative h-52 w-full bg-slate-100">
                    <iframe
                        src="{{ $mapsData['embed_url'] }}"
                        class="w-full h-full border-0 pointer-events-none"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Lokasi {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}">
                    </iframe>
                    <a href="{{ $mapsData['direct_url'] }}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Buka Lokasi Sekolah di Google Maps"
                       class="absolute inset-0 z-10 flex items-end justify-between p-3.5 bg-gradient-to-t from-slate-900/65 via-transparent to-transparent group">
                        <span class="bg-white/95 text-[#0B1E3B] text-xs font-bold px-3.5 py-2 rounded-xl shadow-md group-hover:bg-[#D9A536] transition">
                            📍 Klik Peta untuk Arahkan ke Lokasi ↗
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200">
            <h3 style="color: var(--color-primary);" class="text-2xl font-bold mb-6">Ada yang ingin ditanyakan?</h3>
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('public.inquiry.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label style="color: var(--color-primary);" class="block text-sm font-bold mb-1.5">Nama Orang Tua / Wali</label>
                    <input type="text" name="parent_name" value="{{ old('parent_name') }}" required placeholder="Masukkan nama lengkap Anda"
                           class="w-full rounded-xl border-slate-300 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
                    @error('parent_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="color: var(--color-primary);" class="block text-sm font-bold mb-1.5">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="Contoh: 0812 3456 7890"
                           class="w-full rounded-xl border-slate-300 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
                    @error('whatsapp_number') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label style="color: var(--color-primary);" class="block text-sm font-bold mb-1.5">Pertanyaan</label>
                    <textarea name="question" rows="4" required placeholder="Tuliskan pertanyaan Anda seputar informasi SMP Pelita Sriwijaya..."
                              class="w-full rounded-xl border-slate-300 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">{{ old('question') }}</textarea>
                    @error('question') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" style="background-color: var(--color-primary);" class="w-full hover:opacity-95 text-white font-bold py-3.5 rounded-xl transition shadow-sm">
                    Kirim Pertanyaan
                </button>
            </form>
        </div>
    </div>
</section>
@endsection