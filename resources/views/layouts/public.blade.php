<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $profile->school_name ?? 'SMP Pelita Sriwijaya Palembang')</title>
    @if($profile?->school_logo)
        <link rel="icon" href="{{ Storage::disk('s3')->url($profile->school_logo) }}">
    @endif
    @php
        $selectedFont =$profile?->font_family ?? 'Plus Jakarta Sans';
        $googleFontParam = str_replace(' ', '+',$selectedFont);
        $rootFontSize = match($profile?->font_scale ?? 'normal') {
            'small' => '14.5px',
            'large' => '17.5px',
            default => '16px',
        };
        $primaryColor =$profile?->primary_color ?? '#0B1E3B';
        $accentColor =$profile?->accent_color ?? '#D9A536';
        $welcomeText =$profile
            ? $profile->welcome_text
            : 'Selamat datang di website resmi SMP Pelita Sriwijaya Palembang';
    @endphp
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ $googleFontParam }}:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --font-school: '{{ $selectedFont }}', sans-serif;
            --color-primary: {{ $primaryColor }};
            --color-accent: {{ $accentColor }};
        }
        html {
            font-size: {{ $rootFontSize }};
            font-family: var(--font-school);
        }
        body {
            font-family: var(--font-school);
        }
        .site-container {
            width: 100%;
            max-width: 1360px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
        @media (min-width: 640px) {
            .site-container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
        @media (min-width: 1024px) {
            .site-container {
                padding-left: 2.5rem;
                padding-right: 2.5rem;
            }
        }
        /* Rasio 4:5 diseragamkan dengan cropper & modal detail guru */
        .card-media-teacher {
            width: 100%;
            aspect-ratio: 4 / 5;
        }
        .card-media-post {
            width: 100%;
            height: 195px;
        }
        .card-media-ekskul {
            width: 100%;
            height: 190px;
        }
        .safe-wrap {
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        /* Pengunci Bentuk & Ukuran Modal */
        .modal-box-ekskul {
            width: 100%;
            max-width: 44rem;
            height: 620px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .modal-media-ekskul {
            width: 100%;
            height: 265px;
            flex-shrink: 0;
        }
        .modal-thumb-bar {
            height: 54px;
            flex-shrink: 0;
        }
        .modal-box-teacher {
            width: 100%;
            max-width: 36rem;
            height: 500px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .modal-teacher-avatar {
            width: 128px;
            height: 160px;
            flex-shrink: 0;
        }
        .modal-scroll-area {
            flex: 1 1 0%;
            min-height: 0;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ mobileMenuOpen: false }">
    @if(filled($welcomeText))
    <div style="background-color: var(--color-primary);" class="text-white text-xs sm:text-sm py-2">
        <div class="site-container flex items-center justify-center sm:justify-start gap-2">
            <svg style="color: var(--color-accent);" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            </svg>
            <span>{{ $welcomeText }}</span>
        </div>
    </div>
    @endif

    <header class="sticky top-0 z-40 bg-white border-b border-slate-200 shadow-sm">
        <div class="site-container h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if($profile?->school_logo)
                    <img src="{{ Storage::disk('s3')->url($profile->school_logo) }}"
                         alt="Logo {{ $profile->school_name }}"
                         class="w-12 h-12 object-contain bg-transparent shrink-0">
                @else
                    <div style="background-color: var(--color-primary); border-color: var(--color-accent); color: var(--color-accent);" class="w-11 h-11 rounded-xl border-2 flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                        PS
                    </div>
                @endif
                <div>
                    <span style="color: var(--color-primary);" class="block font-extrabold tracking-tight leading-none text-base sm:text-lg uppercase">
                        {{ $profile?->school_name ?? 'SMP PELITA SRIWIJAYA' }}
                    </span>
                    @if($profile?->school_subname)
                        <span class="block text-[11px] tracking-[0.25em] text-slate-500 font-semibold mt-1 uppercase">
                            {{ $profile->school_subname }}
                        </span>
                    @endif
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}#beranda" class="hover:opacity-75 transition">Beranda</a>
                <a href="{{ route('home') }}#profil" class="hover:opacity-75 transition">Profil Sekolah</a>
                <a href="{{ route('home') }}#guru" class="hover:opacity-75 transition">Direktori Guru</a>
                <a href="{{ route('home') }}#berita" class="hover:opacity-75 transition">Berita & Prestasi</a>
                <a href="{{ route('home') }}#ekskul" class="hover:opacity-75 transition">Ekstrakurikuler</a>
                <a href="{{ route('home') }}#kontak" class="hover:opacity-75 transition">Kontak</a>
            </nav>

            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 focus:outline-none">
                <svg x-show="!mobileMenuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak @click.away="mobileMenuOpen = false" class="lg:hidden bg-white border-t border-slate-200 px-6 py-5 space-y-3 shadow-lg">
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#beranda" class="block py-2 font-semibold text-slate-700">Beranda</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#profil" class="block py-2 font-semibold text-slate-700">Profil Sekolah</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#guru" class="block py-2 font-semibold text-slate-700">Direktori Guru</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#berita" class="block py-2 font-semibold text-slate-700">Berita & Prestasi</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#ekskul" class="block py-2 font-semibold text-slate-700">Ekstrakurikuler</a>
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}#kontak" class="block py-2 font-semibold text-slate-700">Kontak</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#08162C] text-slate-300 pt-16 pb-8">
        <div class="site-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    @if($profile?->school_logo)
                        <img src="{{ Storage::disk('s3')->url($profile->school_logo) }}"
                             alt="Logo Sekolah"
                             class="w-11 h-11 object-contain bg-transparent shrink-0">
                    @else
                        <div style="background-color: var(--color-primary); border-color: var(--color-accent); color: var(--color-accent);" class="w-10 h-10 rounded-xl border-2 flex items-center justify-center font-bold shrink-0">PS</div>
                    @endif
                    <div>
                        <span class="block font-bold text-white leading-tight uppercase">{{ $profile?->school_name ?? 'SMP PELITA SRIWIJAYA' }}</span>
                        @if($profile?->school_subname)
                            <span class="block text-[10px] tracking-[0.25em] text-slate-400 mt-1 uppercase">{{ $profile->school_subname }}</span>
                        @endif
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Membentuk generasi unggul yang berkarakter, berilmu, dan berprestasi di Kota Palembang.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Jelajahi Sekolah</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}#profil" class="hover:text-white transition">Profil Sekolah</a></li>
                    <li><a href="{{ route('public.teachers') }}" class="hover:text-white transition">Direktori Guru</a></li>
                    <li><a href="{{ route('public.posts') }}" class="hover:text-white transition">Berita & Prestasi</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Tautan Informasi</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}#ekskul" class="hover:text-white transition">Ekstrakurikuler</a></li>
                    <li><a href="{{ route('home') }}#kontak" class="hover:text-white transition">Hubungi Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Jam Layanan Sekolah</h4>
                <p class="text-sm text-slate-400">{{ $profile->operating_hours ?? 'Senin - Jumat, 07.00 - 15.00 WIB' }}</p>
                <p class="text-sm text-slate-400 mt-2">Palembang, Sumatera Selatan</p>
            </div>
        </div>
        <div class="site-container pt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} {{ $profile->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>