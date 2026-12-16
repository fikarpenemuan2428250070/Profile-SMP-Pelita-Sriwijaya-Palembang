<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Staf - SMP Pelita Sriwijaya')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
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
        .card-media-ekskul {
            width: 100%;
            height: 185px;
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
        .gallery-thumb-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
        }
        @media (min-width: 640px) {
            .gallery-thumb-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <!-- Top Portal Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="site-container py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="text-sm font-bold text-[#0B1E3B]">Portal Staf</a>
                <span class="text-slate-300">/</span>
                <span class="text-sm font-semibold text-slate-500">@yield('breadcrumb', 'Dashboard')</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:text-[#0B1E3B] px-3 py-2 rounded-lg border border-slate-200">
                    Lihat Website ↗
                </a>
                <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-xl">
                    <span class="w-2 h-2 rounded-full {{ auth()->user()->role === 'admin' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    <span class="text-xs font-bold text-[#0B1E3B]">
                        {{ auth()->user()->role === 'admin' ? 'Admin Utama' : 'Kontributor' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-red-600 hover:bg-red-50 px-3 py-2 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
        <!-- Horizontal Pill Navigation Tabs -->
        <div class="site-container pb-3 overflow-x-auto">
            <nav class="flex items-center gap-2 min-w-max">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'bg-[#0B1E3B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Dashboard
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('portal.profile.edit') }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('portal.profile.*') ? 'bg-[#0B1E3B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Profil & Fasilitas
                    </a>
                    <a href="{{ route('portal.teachers.index') }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('portal.teachers.*') ? 'bg-[#0B1E3B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Direktori Guru
                    </a>
                @endif
                <a href="{{ route('portal.posts.index') }}"
                   class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('portal.posts.*') ? 'bg-[#0B1E3B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Berita & Prestasi
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('portal.ekskul.index') }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('portal.ekskul.*') ? 'bg-[#0B1E3B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Ekstrakurikuler
                    </a>
                    <a href="{{ route('portal.inquiries.index') }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('portal.inquiries.*') ? 'bg-[#0B1E3B] text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Pesan Wali Murid
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="site-container py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Global Interactive Image Cropper Modal -->
    @include('components.image-cropper-modal')
</body>
</html>