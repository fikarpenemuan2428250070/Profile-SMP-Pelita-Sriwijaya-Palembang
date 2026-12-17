<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $profile = \App\Models\SchoolProfile::first();
        $schoolName = $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang';
        $schoolSubname = $profile?->school_subname ?? 'PALEMBANG';
        $selectedFont = $profile?->font_family ?? 'Plus Jakarta Sans';
        $googleFontParam = str_replace(' ', '+', $selectedFont);
    @endphp
    <title>Login Portal Staf - {{ $schoolName }}</title>
    @if($profile?->school_logo)
        <link rel="icon" href="{{ Storage::disk('s3')->url($profile->school_logo) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ $googleFontParam }}:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: '{{ $selectedFont }}', sans-serif;" class="bg-[#0B1E3B] text-slate-800 antialiased selection:bg-[#D9A536] selection:text-[#0B1E3B]">
    <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-10 overflow-hidden">
        <!-- Latar Belakang Dekoratif -->
        @if($profile?->hero_image)
            <img src="{{ Storage::disk('s3')->url($profile->hero_image) }}"
                 alt="{{ $schoolName }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-20">
        @endif
        <div style="background: radial-gradient(circle at top right, rgba(217, 165, 54, 0.16), transparent 45%), linear-gradient(160deg, rgba(11, 30, 59, 0.94) 0%, rgba(8, 22, 44, 0.98) 100%);"
             class="absolute inset-0"></div>

        <!-- Identitas & Logo Sekolah -->
        <div class="relative z-10 w-full max-w-md text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center group">
                @if($profile?->school_logo)
                    <div class="w-20 h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-2.5 flex items-center justify-center shadow-xl group-hover:scale-105 transition">
                        <img src="{{ Storage::disk('s3')->url($profile->school_logo) }}"
                             alt="Logo {{ $schoolName }}"
                             class="w-full h-full object-contain">
                    </div>
                @else
                    <div class="w-16 h-16 rounded-2xl bg-[#0B1E3B] border-2 border-[#D9A536] text-[#D9A536] flex items-center justify-center font-extrabold text-2xl shadow-xl group-hover:scale-105 transition">
                        PS
                    </div>
                @endif
                <span class="mt-4 text-[11px] font-bold tracking-[0.25em] uppercase text-[#D9A536]">
                    Portal Staf & Pendidik
                </span>
                <h1 class="mt-1 text-lg sm:text-xl font-extrabold text-white tracking-tight uppercase">
                    {{ $schoolName }}
                </h1>
                @if($schoolSubname)
                    <span class="text-[11px] tracking-[0.25em] text-slate-300 font-semibold uppercase mt-0.5">
                        {{ $schoolSubname }}
                    </span>
                @endif
            </a>
        </div>

        <!-- Kartu Form Login -->
        <div class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-7 sm:p-8">
            {{ $slot }}
        </div>

        <!-- Tautan Kembali ke Website Utama -->
        <div class="relative z-10 mt-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-white transition">
                <span>←</span>
                <span>Kembali ke Halaman Utama Website</span>
            </a>
        </div>
    </div>
</body>
</html>